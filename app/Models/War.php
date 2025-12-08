<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class War extends Model
{
    protected $fillable = [
        'attacker_territory_id',
        'defender_territory_id',
        'status',
        'result',
        'battle_log',
    ];

    protected $casts = [
        'battle_log' => 'array',
    ];

    public function attackerTerritory(): BelongsTo
    {
        return $this->belongsTo(Territory::class, 'attacker_territory_id');
    }

    public function defenderTerritory(): BelongsTo
    {
        return $this->belongsTo(Territory::class, 'defender_territory_id');
    }

    /**
     * 戦闘を開始する
     */
    public function start(): void
    {
        $this->status = 'in_progress';
        $this->battle_log = [];
        $this->save();
    }

    /**
     * 戦闘処理を実行
     */
    public function processBattle(): void
    {
        if ($this->status !== 'in_progress') {
            return;
        }

        // 攻撃側と防御側の兵力を計算
        $attackerPower = $this->calculateTerritoryPower($this->attackerTerritory);
        $defenderPower = $this->calculateTerritoryPower($this->defenderTerritory);

        // 防御側はボーナスを得る（防御有利）
        $defenderPower = (int)($defenderPower * 1.2);

        // 本拠地の場合はさらに防御ボーナス（+30%）
        if ($this->defenderTerritory->is_capital) {
            $defenderPower = (int)($defenderPower * 1.3);
        }

        // 戦闘ログに記録
        $log = $this->battle_log ?? [];
        $log[] = [
            'attacker_power' => $attackerPower,
            'defender_power' => $defenderPower,
            'timestamp' => now()->toIso8601String(),
        ];
        $this->battle_log = $log;

        // 勝敗判定
        if ($attackerPower > $defenderPower) {
            $this->result = 'attacker_win';

            // 中立地の場合は領地を獲得
            if ($this->defenderTerritory->character_id === null) {
                $this->capturTerritory();
            }

            // 資源を略奪
            $this->plunderResources();
        } else {
            $this->result = 'defender_win';
        }

        $this->status = 'completed';
        $this->save();

        // 損失を計算して適用
        $this->applyLosses($attackerPower, $defenderPower);
    }

    /**
     * 領地の総戦力を計算
     */
    private function calculateTerritoryPower(Territory $territory): int
    {
        $totalPower = 0;

        foreach ($territory->troops as $troop) {
            $troopType = $troop->troopType;
            // 攻撃力と防御力の平均 × 数量
            $unitPower = (($troopType->attack + $troopType->defense) / 2) * $troop->quantity;
            $totalPower += $unitPower;
        }

        return (int)$totalPower;
    }

    /**
     * 戦闘による損失を適用
     */
    private function applyLosses(int $attackerPower, int $defenderPower): void
    {
        // 攻撃側の損失率（防御側の戦力に応じて）
        $attackerLossRate = min(0.8, $defenderPower / max(1, $attackerPower));

        // 防御側の損失率（攻撃側の戦力に応じて）
        $defenderLossRate = min(0.8, $attackerPower / max(1, $defenderPower));

        // 攻撃側の損失
        foreach ($this->attackerTerritory->troops as $troop) {
            $losses = (int)($troop->quantity * $attackerLossRate);
            $troop->quantity = max(0, $troop->quantity - $losses);
            $troop->save();
        }

        // 防御側の損失
        foreach ($this->defenderTerritory->troops as $troop) {
            $losses = (int)($troop->quantity * $defenderLossRate);
            $troop->quantity = max(0, $troop->quantity - $losses);
            $troop->save();
        }
    }

    /**
     * 戦争が終了しているか確認
     */
    public function isFinished(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * 領地を占領する（中立地のみ）
     */
    private function capturTerritory(): void
    {
        $defenderTerritory = $this->defenderTerritory;

        // 中立地のみ占領可能
        if ($defenderTerritory->character_id !== null) {
            return;
        }

        // 攻撃側のキャラクターIDを設定
        $defenderTerritory->character_id = $this->attackerTerritory->character_id;
        $defenderTerritory->name = $this->attackerTerritory->character->name . 'の領地';
        $defenderTerritory->save();
    }

    /**
     * 資源を略奪する
     */
    private function plunderResources(): void
    {
        $defenderResource = $this->defenderTerritory->resource;
        $attackerResource = $this->attackerTerritory->resource;

        // 本拠地の場合は略奪量を減らす（20%のみ）
        $plunderRate = $this->defenderTerritory->is_capital ? 0.2 : 0.3;

        // 略奪する資源量を計算
        $plunderedFood = (int)($defenderResource->food * $plunderRate);
        $plunderedWood = (int)($defenderResource->wood * $plunderRate);
        $plunderedGold = (int)($defenderResource->gold * $plunderRate);
        $plunderedStone = (int)($defenderResource->stone * $plunderRate);

        // 防御側から資源を減らす
        $defenderResource->food = max(0, $defenderResource->food - $plunderedFood);
        $defenderResource->wood = max(0, $defenderResource->wood - $plunderedWood);
        $defenderResource->gold = max(0, $defenderResource->gold - $plunderedGold);
        $defenderResource->stone = max(0, $defenderResource->stone - $plunderedStone);
        $defenderResource->save();

        // 攻撃側に資源を追加
        $attackerResource->food += $plunderedFood;
        $attackerResource->wood += $plunderedWood;
        $attackerResource->gold += $plunderedGold;
        $attackerResource->stone += $plunderedStone;
        $attackerResource->save();
    }
}

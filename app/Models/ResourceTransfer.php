<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceTransfer extends Model
{
    protected $fillable = [
        'from_territory_id',
        'to_territory_id',
        'food',
        'wood',
        'gold',
        'stone',
        'status',
        'turns_remaining',
    ];

    /**
     * 送信元領地
     */
    public function fromTerritory(): BelongsTo
    {
        return $this->belongsTo(Territory::class, 'from_territory_id');
    }

    /**
     * 送信先領地
     */
    public function toTerritory(): BelongsTo
    {
        return $this->belongsTo(Territory::class, 'to_territory_id');
    }

    /**
     * 2つの領地間の距離から必要なターン数を計算
     * 距離10ごとに1ターン（最低1ターン）
     */
    public static function calculateTurnsRequired(Territory $from, Territory $to): int
    {
        $distance = sqrt(
            pow($to->x - $from->x, 2) + pow($to->y - $from->y, 2)
        );

        return max(1, (int)ceil($distance / 10));
    }

    /**
     * ターン進行処理
     */
    public function progressTurn(): void
    {
        if ($this->status !== 'pending') {
            return;
        }

        $this->turns_remaining--;

        if ($this->turns_remaining <= 0) {
            $this->complete();
        } else {
            $this->save();
        }
    }

    /**
     * 輸送完了処理
     */
    public function complete(): void
    {
        // 送信先の資源に追加
        $toResource = $this->toTerritory->resource;
        $toResource->food += $this->food;
        $toResource->wood += $this->wood;
        $toResource->gold += $this->gold;
        $toResource->stone += $this->stone;
        $toResource->save();

        // ステータスを完了に
        $this->status = 'completed';
        $this->turns_remaining = 0;
        $this->save();
    }

    /**
     * 輸送キャンセル処理（資源を送信元に返却）
     */
    public function cancel(): void
    {
        if ($this->status !== 'pending') {
            return;
        }

        // 送信元に資源を返却
        $fromResource = $this->fromTerritory->resource;
        $fromResource->food += $this->food;
        $fromResource->wood += $this->wood;
        $fromResource->gold += $this->gold;
        $fromResource->stone += $this->stone;
        $fromResource->save();

        // ステータスをキャンセルに
        $this->status = 'cancelled';
        $this->save();
    }
}

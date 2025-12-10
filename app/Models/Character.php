<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nation_id',
        'name',
        'class',
        'level',
        'experience',
        'hp',
        'max_hp',
        'mp',
        'max_mp',
        'attack',
        'magic_attack',
        'defense',
        'speed',
        'hp_growth',
        'mp_growth',
        'attack_growth',
        'magic_attack_growth',
        'defense_growth',
        'speed_growth',
    ];

    protected $casts = [
        'hp_growth' => 'decimal:2',
        'mp_growth' => 'decimal:2',
        'attack_growth' => 'decimal:2',
        'magic_attack_growth' => 'decimal:2',
        'defense_growth' => 'decimal:2',
        'speed_growth' => 'decimal:2',
    ];

    // リレーション
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nation(): BelongsTo
    {
        return $this->belongsTo(Nation::class);
    }

    public function territories(): HasMany
    {
        return $this->hasMany(Territory::class);
    }

    public function battles(): HasMany
    {
        return $this->hasMany(Battle::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'character_skills');
    }

    public function dungeonExplorations(): HasMany
    {
        return $this->hasMany(DungeonExploration::class);
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function equippedItems(): HasMany
    {
        return $this->hasMany(EquippedItem::class);
    }

    // 職業別の初期ステータスを取得
    public static function getClassStats(string $class): array
    {
        return match ($class) {
            'warrior' => [
                'max_hp' => 120,
                'max_mp' => 30,
                'attack' => 15,
                'magic_attack' => 5,
                'defense' => 10,
                'speed' => 8,
                'hp_growth' => 1.25,
                'mp_growth' => 1.05,
                'attack_growth' => 1.20,
                'magic_attack_growth' => 1.05,
                'defense_growth' => 1.15,
                'speed_growth' => 1.08,
            ],
            'mage' => [
                'max_hp' => 80,
                'max_mp' => 100,
                'attack' => 5,
                'magic_attack' => 20,
                'defense' => 5,
                'speed' => 12,
                'hp_growth' => 1.10,
                'mp_growth' => 1.25,
                'attack_growth' => 1.05,
                'magic_attack_growth' => 1.25,
                'defense_growth' => 1.05,
                'speed_growth' => 1.12,
            ],
            'merchant' => [
                'max_hp' => 100,
                'max_mp' => 50,
                'attack' => 10,
                'magic_attack' => 10,
                'defense' => 8,
                'speed' => 10,
                'hp_growth' => 1.15,
                'mp_growth' => 1.10,
                'attack_growth' => 1.12,
                'magic_attack_growth' => 1.12,
                'defense_growth' => 1.10,
                'speed_growth' => 1.10,
            ],
            'thief' => [
                'max_hp' => 90,
                'max_mp' => 40,
                'attack' => 12,
                'magic_attack' => 8,
                'defense' => 6,
                'speed' => 18,
                'hp_growth' => 1.12,
                'mp_growth' => 1.08,
                'attack_growth' => 1.18,
                'magic_attack_growth' => 1.10,
                'defense_growth' => 1.08,
                'speed_growth' => 1.20,
            ],
            default => throw new \InvalidArgumentException("Invalid class: {$class}"),
        };
    }

    // 職業別の初期スキルを取得
    public static function getInitialSkills(string $class): array
    {
        return match ($class) {
            'warrior' => [],
            'mage' => ['ファイア', 'ヒール'],
            'merchant' => ['ヒール'],
            'thief' => [],
            default => [],
        };
    }

    /**
     * 経験値を獲得してレベルアップ判定
     */
    public function gainExperience(int $amount): int
    {
        $this->experience += $amount;
        $levelUps = 0;

        // レベルアップ判定（必要経験値に到達したら繰り返しレベルアップ）
        while ($this->experience >= $this->getRequiredExperience()) {
            $this->experience -= $this->getRequiredExperience();
            $this->levelUp();
            $levelUps++;
        }

        $this->save();

        return $levelUps;
    }

    /**
     * レベルアップ処理（ステータス上昇）
     */
    public function levelUp(): void
    {
        $this->level += 1;

        // ステータスを成長率で上昇
        $this->max_hp = (int) ($this->max_hp * $this->hp_growth);
        $this->max_mp = (int) ($this->max_mp * $this->mp_growth);
        $this->attack = (int) ($this->attack * $this->attack_growth);
        $this->magic_attack = (int) ($this->magic_attack * $this->magic_attack_growth);
        $this->defense = (int) ($this->defense * $this->defense_growth);
        $this->speed = (int) ($this->speed * $this->speed_growth);

        // HPとMPを全回復
        $this->heal();
    }

    /**
     * 次のレベルに必要な経験値を計算
     * レベル * 100 の経験値が必要
     */
    public function getRequiredExperience(): int
    {
        return $this->level * 100;
    }

    /**
     * HPとMPを全回復
     */
    public function heal(): void
    {
        $this->hp = $this->max_hp;
        $this->mp = $this->max_mp;
    }

    /**
     * 装備込みの総合ステータスを取得
     */
    public function getTotalStats(): array
    {
        $baseStats = [
            'hp' => $this->hp,
            'max_hp' => $this->max_hp,
            'mp' => $this->mp,
            'max_mp' => $this->max_mp,
            'attack' => $this->attack,
            'magic_attack' => $this->magic_attack,
            'defense' => $this->defense,
            'speed' => $this->speed,
        ];

        // 装備品のボーナスを加算
        $equipped = $this->equippedItems()->with('equipmentType')->get();

        foreach ($equipped as $equippedItem) {
            $equipment = $equippedItem->equipmentType;
            $baseStats['max_hp'] += $equipment->hp_bonus ?? 0;
            $baseStats['max_mp'] += $equipment->mp_bonus ?? 0;
            $baseStats['attack'] += $equipment->attack_bonus ?? 0;
            $baseStats['magic_attack'] += $equipment->magic_attack_bonus ?? 0;
            $baseStats['defense'] += $equipment->defense_bonus ?? 0;
            $baseStats['speed'] += $equipment->speed_bonus ?? 0;
        }

        return $baseStats;
    }

    /**
     * 装備品を装備する
     *
     * @param int $equipmentTypeId 装備品タイプID
     * @param string $slot スロット (weapon, head, body, accessory)
     * @return bool|string 成功時true、失敗時エラーメッセージ
     */
    public function equipItem(int $equipmentTypeId, string $slot): bool|string
    {
        $equipment = EquipmentType::find($equipmentTypeId);

        if (!$equipment) {
            return '装備品が見つかりません';
        }

        // レベル要件チェック
        if ($this->level < $equipment->level_requirement) {
            return "レベル{$equipment->level_requirement}以上が必要です";
        }

        // インベントリに存在するかチェック
        if (!Inventory::hasItem($this->id, $equipmentTypeId)) {
            return 'この装備品を所持していません';
        }

        // 既に装備している場合は外す
        $existingEquip = $this->equippedItems()->where('slot', $slot)->first();
        if ($existingEquip) {
            $this->unequipItem($slot);
        }

        // 装備する
        EquippedItem::create([
            'character_id' => $this->id,
            'slot' => $slot,
            'equipment_type_id' => $equipmentTypeId,
        ]);

        // インベントリから削除
        Inventory::removeItem($this->id, $equipmentTypeId, 1);

        return true;
    }

    /**
     * 装備品を外す
     *
     * @param string $slot スロット (weapon, head, body, accessory)
     * @return bool|string 成功時true、失敗時エラーメッセージ
     */
    public function unequipItem(string $slot): bool|string
    {
        $equippedItem = $this->equippedItems()->where('slot', $slot)->first();

        if (!$equippedItem) {
            return 'そのスロットには何も装備していません';
        }

        $equipmentTypeId = $equippedItem->equipment_type_id;

        // 装備を外す
        $equippedItem->delete();

        // インベントリに戻す
        Inventory::addItem($this->id, $equipmentTypeId, 1);

        return true;
    }
}

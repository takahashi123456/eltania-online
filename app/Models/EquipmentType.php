<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EquipmentType extends Model
{
    // レア度の定数定義
    public const RARITY_COMMON = 'common';
    public const RARITY_UNCOMMON = 'uncommon';
    public const RARITY_RARE = 'rare';
    public const RARITY_EPIC = 'epic';
    public const RARITY_LEGENDARY = 'legendary';

    // 装備タイプの定数定義
    public const TYPE_WEAPON = 'weapon';
    public const TYPE_ARMOR = 'armor';
    public const TYPE_ACCESSORY = 'accessory';

    protected $fillable = [
        'name',
        'type',
        'rarity',
        'level_requirement',
        'hp_bonus',
        'mp_bonus',
        'attack_bonus',
        'magic_attack_bonus',
        'defense_bonus',
        'speed_bonus',
        'description',
    ];

    protected $casts = [
        'level_requirement' => 'integer',
        'hp_bonus' => 'integer',
        'mp_bonus' => 'integer',
        'attack_bonus' => 'integer',
        'magic_attack_bonus' => 'integer',
        'defense_bonus' => 'integer',
        'speed_bonus' => 'integer',
    ];

    /**
     * インベントリ（所持しているキャラクター）
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * 装備中のアイテム
     */
    public function equippedItems(): HasMany
    {
        return $this->hasMany(EquippedItem::class);
    }

    /**
     * レア度に応じた色を取得
     */
    public function getRarityColorAttribute(): string
    {
        return match($this->rarity) {
            'common' => 'gray',
            'uncommon' => 'green',
            'rare' => 'blue',
            'epic' => 'purple',
            'legendary' => 'orange',
            default => 'gray',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'color',
        'flag_icon',
        'hp_bonus',
        'mp_bonus',
        'attack_bonus',
        'magic_attack_bonus',
        'defense_bonus',
        'speed_bonus',
        'resource_bonus_percent',
    ];

    protected $casts = [
        'hp_bonus' => 'integer',
        'mp_bonus' => 'integer',
        'attack_bonus' => 'integer',
        'magic_attack_bonus' => 'integer',
        'defense_bonus' => 'integer',
        'speed_bonus' => 'integer',
        'resource_bonus_percent' => 'integer',
    ];

    /**
     * この国に所属するキャラクター
     */
    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }

    /**
     * 国のステータスボーナスを配列で取得
     */
    public function getStatBonuses(): array
    {
        return [
            'hp' => $this->hp_bonus,
            'mp' => $this->mp_bonus,
            'attack' => $this->attack_bonus,
            'magic_attack' => $this->magic_attack_bonus,
            'defense' => $this->defense_bonus,
            'speed' => $this->speed_bonus,
        ];
    }
}

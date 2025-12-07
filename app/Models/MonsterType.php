<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonsterType extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'description',
        'icon',
        'hp',
        'attack',
        'defense',
        'speed',
        'gold_min',
        'gold_max',
        'experience',
    ];

    /**
     * モンスタータイプが持つバトルのリレーション
     */
    public function battles(): HasMany
    {
        return $this->hasMany(Battle::class);
    }

    /**
     * ランダムなゴールド値を取得
     * gold_min ~ gold_max の範囲でランダムな値を返す
     */
    public function getRandomGold(): int
    {
        return rand($this->gold_min, $this->gold_max);
    }
}

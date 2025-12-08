<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dungeon extends Model
{
    protected $fillable = [
        'name',
        'description',
        'max_floor',
        'width',
        'height',
    ];

    /**
     * ダンジョンの階層マップ
     */
    public function maps(): HasMany
    {
        return $this->hasMany(DungeonMap::class);
    }

    /**
     * このダンジョンの探索状態
     */
    public function explorations(): HasMany
    {
        return $this->hasMany(DungeonExploration::class);
    }

    /**
     * 指定階層のマップを取得
     */
    public function getMap(int $floor): ?DungeonMap
    {
        return $this->maps()->where('floor', $floor)->first();
    }
}

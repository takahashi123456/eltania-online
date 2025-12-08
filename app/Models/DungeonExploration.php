<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DungeonExploration extends Model
{
    protected $fillable = [
        'character_id',
        'dungeon_id',
        'current_floor',
        'position_x',
        'position_y',
        'direction',
        'explored_tiles',
    ];

    protected $casts = [
        'explored_tiles' => 'array',
    ];

    /**
     * 探索しているキャラクター
     */
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    /**
     * 探索中のダンジョン
     */
    public function dungeon(): BelongsTo
    {
        return $this->belongsTo(Dungeon::class);
    }

    /**
     * タイルが探索済みか確認
     */
    public function isTileExplored(int $x, int $y): bool
    {
        $explored = $this->explored_tiles ?? [];
        return in_array("{$x},{$y}", $explored);
    }

    /**
     * タイルを探索済みにする
     */
    public function exploreTile(int $x, int $y): void
    {
        $explored = $this->explored_tiles ?? [];
        $key = "{$x},{$y}";

        if (!in_array($key, $explored)) {
            $explored[] = $key;
            $this->explored_tiles = $explored;
            $this->save();
        }
    }
}

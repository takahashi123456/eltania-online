<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DungeonMap extends Model
{
    protected $fillable = [
        'dungeon_id',
        'floor',
        'map_data',
        'seed',
    ];

    protected $casts = [
        'map_data' => 'array',
    ];

    /**
     * このマップが属するダンジョン
     */
    public function dungeon(): BelongsTo
    {
        return $this->belongsTo(Dungeon::class);
    }
}

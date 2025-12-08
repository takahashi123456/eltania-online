<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Troop extends Model
{
    protected $fillable = [
        'territory_id',
        'troop_type_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    public function troopType(): BelongsTo
    {
        return $this->belongsTo(TroopType::class);
    }
}

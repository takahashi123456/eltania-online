<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'element',
        'mp_cost',
        'power_multiplier',
        'heal_percentage',
    ];

    protected $casts = [
        'power_multiplier' => 'decimal:1',
        'mp_cost' => 'integer',
        'heal_percentage' => 'integer',
    ];

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_skills');
    }
}

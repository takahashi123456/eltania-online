<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FacilityType extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'description',
        'icon',
        'base_cost_food',
        'base_cost_wood',
        'base_cost_gold',
        'base_cost_stone',
        'base_construction_turns',
        'food_production',
        'wood_production',
        'gold_production',
        'stone_production',
    ];

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    // レベルに応じたコストを計算
    public function getCostForLevel(int $level): array
    {
        $multiplier = pow(1.5, $level - 1);

        return [
            'food' => (int) ($this->base_cost_food * $multiplier),
            'wood' => (int) ($this->base_cost_wood * $multiplier),
            'gold' => (int) ($this->base_cost_gold * $multiplier),
            'stone' => (int) ($this->base_cost_stone * $multiplier),
            'turns' => (int) ($this->base_construction_turns * $multiplier),
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TroopType extends Model
{
    protected $fillable = [
        'key',
        'name',
        'description',
        'food_cost',
        'wood_cost',
        'gold_cost',
        'stone_cost',
        'training_turns',
        'attack',
        'defense',
        'speed',
    ];

    protected $casts = [
        'food_cost' => 'integer',
        'wood_cost' => 'integer',
        'gold_cost' => 'integer',
        'stone_cost' => 'integer',
        'training_turns' => 'integer',
        'attack' => 'integer',
        'defense' => 'integer',
        'speed' => 'integer',
    ];

    public function troops(): HasMany
    {
        return $this->hasMany(Troop::class);
    }

    public function trainingQueues(): HasMany
    {
        return $this->hasMany(TrainingQueue::class);
    }

    /**
     * 指定数量の訓練に必要な総コストを計算
     */
    public function getTotalCost(int $quantity): array
    {
        return [
            'food' => $this->food_cost * $quantity,
            'wood' => $this->wood_cost * $quantity,
            'gold' => $this->gold_cost * $quantity,
            'stone' => $this->stone_cost * $quantity,
        ];
    }

    /**
     * 資源が訓練に十分か確認
     */
    public function canAfford(Resource $resource, int $quantity): bool
    {
        $cost = $this->getTotalCost($quantity);

        return $resource->food >= $cost['food'] &&
               $resource->wood >= $cost['wood'] &&
               $resource->gold >= $cost['gold'] &&
               $resource->stone >= $cost['stone'];
    }
}

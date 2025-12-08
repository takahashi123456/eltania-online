<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Territory extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_id',
        'name',
        'x',
        'y',
        'level',
        'is_capital',
        'garrison_defense',
    ];

    // リレーション
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    public function constructionQueues(): HasMany
    {
        return $this->hasMany(ConstructionQueue::class);
    }

    public function troops(): HasMany
    {
        return $this->hasMany(Troop::class);
    }

    public function trainingQueues(): HasMany
    {
        return $this->hasMany(TrainingQueue::class);
    }

    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(ResourceTransfer::class, 'from_territory_id');
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(ResourceTransfer::class, 'to_territory_id');
    }

    // 施設からの総生産量を計算
    public function getTotalProduction(): array
    {
        $production = [
            'food' => $this->resource->food_production ?? 0,
            'wood' => $this->resource->wood_production ?? 0,
            'gold' => $this->resource->gold_production ?? 0,
            'stone' => $this->resource->stone_production ?? 0,
        ];

        foreach ($this->facilities as $facility) {
            $facilityProduction = $facility->getProduction();
            $production['food'] += $facilityProduction['food'];
            $production['wood'] += $facilityProduction['wood'];
            $production['gold'] += $facilityProduction['gold'];
            $production['stone'] += $facilityProduction['stone'];
        }

        return $production;
    }

    public function resource(): HasOne
    {
        return $this->hasOne(Resource::class);
    }
}

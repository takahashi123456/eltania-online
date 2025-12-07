<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'territory_id',
        'facility_type_id',
        'level',
    ];

    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    public function facilityType(): BelongsTo
    {
        return $this->belongsTo(FacilityType::class);
    }

    // この施設の生産量を取得
    public function getProduction(): array
    {
        return [
            'food' => $this->facilityType->food_production * $this->level,
            'wood' => $this->facilityType->wood_production * $this->level,
            'gold' => $this->facilityType->gold_production * $this->level,
            'stone' => $this->facilityType->stone_production * $this->level,
        ];
    }
}

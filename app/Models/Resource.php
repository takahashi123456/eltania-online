<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'territory_id',
        'food',
        'wood',
        'gold',
        'stone',
        'food_production',
        'wood_production',
        'gold_production',
        'stone_production',
    ];

    // リレーション
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    // 資源を生産（施設ボーナス込み）
    public function produce(): void
    {
        $totalProduction = $this->territory->getTotalProduction();

        $this->food += $totalProduction['food'];
        $this->wood += $totalProduction['wood'];
        $this->gold += $totalProduction['gold'];
        $this->stone += $totalProduction['stone'];
        $this->save();
    }
}

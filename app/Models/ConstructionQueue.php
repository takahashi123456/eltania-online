<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConstructionQueue extends Model
{
    use HasFactory;

    protected $fillable = [
        'territory_id',
        'facility_type_id',
        'turns_remaining',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    public function facilityType(): BelongsTo
    {
        return $this->belongsTo(FacilityType::class);
    }

    // ターン進行
    public function progressTurn(): void
    {
        $this->turns_remaining--;

        if ($this->turns_remaining <= 0) {
            $this->complete();
        } else {
            $this->save();
        }
    }

    // 建設完了
    private function complete(): void
    {
        // 施設を作成または既存施設をレベルアップ
        $facility = Facility::firstOrCreate(
            [
                'territory_id' => $this->territory_id,
                'facility_type_id' => $this->facility_type_id,
            ],
            ['level' => 0]
        );

        $facility->level++;
        $facility->save();

        // 建設キューから削除
        $this->delete();
    }
}

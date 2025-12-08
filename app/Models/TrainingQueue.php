<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingQueue extends Model
{
    protected $fillable = [
        'territory_id',
        'troop_type_id',
        'quantity',
        'turns_remaining',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'turns_remaining' => 'integer',
    ];

    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    public function troopType(): BelongsTo
    {
        return $this->belongsTo(TroopType::class);
    }

    /**
     * ターンを進める
     */
    public function progressTurn(): void
    {
        $this->turns_remaining--;

        if ($this->turns_remaining <= 0) {
            $this->complete();
        } else {
            $this->save();
        }
    }

    /**
     * 訓練が完了したか確認
     */
    public function isCompleted(): bool
    {
        return $this->turns_remaining <= 0;
    }

    /**
     * 訓練完了処理（兵士を追加）
     */
    public function complete(): void
    {
        if (!$this->isCompleted()) {
            return;
        }

        // 既存の兵士レコードを取得または作成
        $troop = Troop::firstOrCreate(
            [
                'territory_id' => $this->territory_id,
                'troop_type_id' => $this->troop_type_id,
            ],
            [
                'quantity' => 0,
            ]
        );

        // 訓練した数量を追加
        $troop->quantity += $this->quantity;
        $troop->save();

        // 訓練キューを削除
        $this->delete();
    }
}

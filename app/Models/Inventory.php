<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = [
        'character_id',
        'equipment_type_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * キャラクター
     */
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    /**
     * 装備品タイプ
     */
    public function equipmentType(): BelongsTo
    {
        return $this->belongsTo(EquipmentType::class);
    }

    /**
     * アイテムを追加
     * 既に所持している場合は個数を増やす
     */
    public static function addItem(int $characterId, int $equipmentTypeId, int $quantity = 1): self
    {
        $inventory = self::where('character_id', $characterId)
            ->where('equipment_type_id', $equipmentTypeId)
            ->first();

        if ($inventory) {
            $inventory->quantity += $quantity;
            $inventory->save();
        } else {
            $inventory = self::create([
                'character_id' => $characterId,
                'equipment_type_id' => $equipmentTypeId,
                'quantity' => $quantity,
            ]);
        }

        return $inventory;
    }

    /**
     * アイテムを削除
     * 個数が0になったらレコードを削除
     */
    public static function removeItem(int $characterId, int $equipmentTypeId, int $quantity = 1): bool
    {
        $inventory = self::where('character_id', $characterId)
            ->where('equipment_type_id', $equipmentTypeId)
            ->first();

        if (!$inventory) {
            return false;
        }

        if ($inventory->quantity <= $quantity) {
            $inventory->delete();
        } else {
            $inventory->quantity -= $quantity;
            $inventory->save();
        }

        return true;
    }

    /**
     * 指定した装備品の所持数を取得
     */
    public static function getQuantity(int $characterId, int $equipmentTypeId): int
    {
        $inventory = self::where('character_id', $characterId)
            ->where('equipment_type_id', $equipmentTypeId)
            ->first();

        return $inventory ? $inventory->quantity : 0;
    }

    /**
     * アイテムを所持しているか確認
     */
    public static function hasItem(int $characterId, int $equipmentTypeId): bool
    {
        return self::getQuantity($characterId, $equipmentTypeId) > 0;
    }
}

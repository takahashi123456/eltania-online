<?php

namespace App\Http\Controllers;

use App\Models\EquipmentType;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentController extends Controller
{
    /**
     * インベントリ画面
     */
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();

        if (!$character) {
            return Inertia::render('Character/Create');
        }

        // インベントリを取得（装備品情報も含む）
        $inventory = $character->inventory()
            ->with('equipmentType')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'equipment_type_id' => $item->equipment_type_id,
                    'quantity' => $item->quantity,
                    'equipment' => [
                        'id' => $item->equipmentType->id,
                        'name' => $item->equipmentType->name,
                        'type' => $item->equipmentType->type,
                        'rarity' => $item->equipmentType->rarity,
                        'level_requirement' => $item->equipmentType->level_requirement,
                        'hp_bonus' => $item->equipmentType->hp_bonus,
                        'mp_bonus' => $item->equipmentType->mp_bonus,
                        'attack_bonus' => $item->equipmentType->attack_bonus,
                        'magic_attack_bonus' => $item->equipmentType->magic_attack_bonus,
                        'defense_bonus' => $item->equipmentType->defense_bonus,
                        'speed_bonus' => $item->equipmentType->speed_bonus,
                        'description' => $item->equipmentType->description,
                    ],
                ];
            });

        // 装備中のアイテムを取得
        $equippedItems = $character->equippedItems()
            ->with('equipmentType')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'slot' => $item->slot,
                    'equipment_type_id' => $item->equipment_type_id,
                    'equipment' => [
                        'id' => $item->equipmentType->id,
                        'name' => $item->equipmentType->name,
                        'type' => $item->equipmentType->type,
                        'rarity' => $item->equipmentType->rarity,
                        'level_requirement' => $item->equipmentType->level_requirement,
                        'hp_bonus' => $item->equipmentType->hp_bonus,
                        'mp_bonus' => $item->equipmentType->mp_bonus,
                        'attack_bonus' => $item->equipmentType->attack_bonus,
                        'magic_attack_bonus' => $item->equipmentType->magic_attack_bonus,
                        'defense_bonus' => $item->equipmentType->defense_bonus,
                        'speed_bonus' => $item->equipmentType->speed_bonus,
                        'description' => $item->equipmentType->description,
                    ],
                ];
            })
            ->keyBy('slot');

        // 装備込みの総合ステータスを取得
        $totalStats = $character->getTotalStats();

        return Inertia::render('Game/Equipment/Index', [
            'character' => $character,
            'inventory' => $inventory,
            'equippedItems' => $equippedItems,
            'totalStats' => $totalStats,
        ]);
    }

    /**
     * 装備する
     */
    public function equip(Request $request)
    {
        $validated = $request->validate([
            'equipment_type_id' => 'required|integer|exists:equipment_types,id',
            'slot' => 'required|string|in:weapon,head,body,accessory',
        ]);

        $character = auth()->user()->characters()->first();

        if (!$character) {
            return back()->with('error', 'キャラクターが見つかりません');
        }

        $result = $character->equipItem(
            $validated['equipment_type_id'],
            $validated['slot']
        );

        if ($result !== true) {
            return back()->with('error', $result);
        }

        $equipment = EquipmentType::find($validated['equipment_type_id']);

        return redirect()->route('equipment.index')
            ->with('success', "{$equipment->name}を装備しました");
    }

    /**
     * 装備を外す
     */
    public function unequip(Request $request)
    {
        $validated = $request->validate([
            'slot' => 'required|string|in:weapon,head,body,accessory',
        ]);

        $character = auth()->user()->characters()->first();

        if (!$character) {
            return back()->with('error', 'キャラクターが見つかりません');
        }

        $result = $character->unequipItem($validated['slot']);

        if ($result !== true) {
            return back()->with('error', $result);
        }

        return redirect()->route('equipment.index')
            ->with('success', '装備を外しました');
    }
}

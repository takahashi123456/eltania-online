<?php

namespace App\Http\Controllers;

use App\Models\Territory;
use App\Models\TrainingQueue;
use App\Models\TroopType;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TroopController extends Controller
{
    // 軍事管理画面
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();
        $territory = $this->getCurrentTerritory($character);
        $troopTypes = TroopType::all();

        return Inertia::render('Game/Military', [
            'territory' => $territory,
            'troopTypes' => $troopTypes,
        ]);
    }

    // 現在選択中の領地を取得
    private function getCurrentTerritory($character)
    {
        $territoryId = session('current_territory_id');

        if ($territoryId) {
            $territory = $character->territories()
                ->with(['troops.troopType', 'trainingQueues.troopType', 'resource', 'facilities.facilityType'])
                ->find($territoryId);

            if ($territory) {
                return $territory;
            }
        }

        $territory = $character->territories()
            ->with(['troops.troopType', 'trainingQueues.troopType', 'resource', 'facilities.facilityType'])
            ->where('is_capital', true)
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
            return $territory;
        }

        $territory = $character->territories()
            ->with(['troops.troopType', 'trainingQueues.troopType', 'resource', 'facilities.facilityType'])
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
        }

        return $territory;
    }

    // 兵士訓練開始
    public function train(Request $request)
    {
        $validated = $request->validate([
            'territory_id' => 'required|exists:territories,id',
            'troop_type_id' => 'required|exists:troop_types,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $territory = Territory::with('resource', 'facilities.facilityType')->findOrFail($validated['territory_id']);
        $troopType = TroopType::findOrFail($validated['troop_type_id']);
        $quantity = $validated['quantity'];

        // 自分の領地か確認
        if ($territory->character->user_id !== auth()->id()) {
            return back()->withErrors(['error' => '自分の領地ではありません']);
        }

        // 兵舎があるか確認
        $hasBarracks = $territory->facilities()
            ->whereHas('facilityType', function ($query) {
                $query->where('key', 'barracks');
            })
            ->exists();

        if (!$hasBarracks) {
            return back()->withErrors(['error' => '兵舎が必要です']);
        }

        // 資源チェック
        $resource = $territory->resource;
        if (!$troopType->canAfford($resource, $quantity)) {
            return back()->withErrors(['error' => '資源が不足しています']);
        }

        // 資源を消費
        $cost = $troopType->getTotalCost($quantity);
        $resource->food -= $cost['food'];
        $resource->wood -= $cost['wood'];
        $resource->gold -= $cost['gold'];
        $resource->stone -= $cost['stone'];
        $resource->save();

        // 訓練キューに追加
        TrainingQueue::create([
            'territory_id' => $territory->id,
            'troop_type_id' => $troopType->id,
            'quantity' => $quantity,
            'turns_remaining' => $troopType->training_turns,
        ]);

        return redirect()->route('game.military')->with('success', '訓練を開始しました');
    }
}

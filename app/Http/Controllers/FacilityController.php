<?php

namespace App\Http\Controllers;

use App\Models\ConstructionQueue;
use App\Models\FacilityType;
use App\Models\Territory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FacilityController extends Controller
{
    // 内政管理画面
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();
        $territory = $this->getCurrentTerritory($character);
        $facilityTypes = FacilityType::all();

        return Inertia::render('Game/Internal', [
            'territory' => $territory,
            'facilityTypes' => $facilityTypes,
        ]);
    }

    // 現在選択中の領地を取得
    private function getCurrentTerritory($character)
    {
        $territoryId = session('current_territory_id');

        if ($territoryId) {
            $territory = $character->territories()
                ->with(['facilities.facilityType', 'constructionQueues.facilityType', 'resource'])
                ->find($territoryId);

            if ($territory) {
                return $territory;
            }
        }

        $territory = $character->territories()
            ->with(['facilities.facilityType', 'constructionQueues.facilityType', 'resource'])
            ->where('is_capital', true)
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
            return $territory;
        }

        $territory = $character->territories()
            ->with(['facilities.facilityType', 'constructionQueues.facilityType', 'resource'])
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
        }

        return $territory;
    }

    // 施設を建設
    public function construct(Request $request)
    {
        $validated = $request->validate([
            'territory_id' => 'required|exists:territories,id',
            'facility_type_id' => 'required|exists:facility_types,id',
        ]);

        $territory = Territory::with('resource', 'facilities')->findOrFail($validated['territory_id']);
        $facilityType = FacilityType::findOrFail($validated['facility_type_id']);

        // 自分の領地か確認
        if ($territory->character->user_id !== auth()->id()) {
            return back()->withErrors(['error' => '自分の領地ではありません']);
        }

        // 既存の施設レベルを確認
        $existingFacility = $territory->facilities()->where('facility_type_id', $facilityType->id)->first();
        $nextLevel = $existingFacility ? $existingFacility->level + 1 : 1;

        // コストを計算
        $cost = $facilityType->getCostForLevel($nextLevel);

        // 資源チェック
        $resource = $territory->resource;
        if ($resource->food < $cost['food'] ||
            $resource->wood < $cost['wood'] ||
            $resource->gold < $cost['gold'] ||
            $resource->stone < $cost['stone']) {
            return back()->withErrors(['error' => '資源が不足しています']);
        }

        // 建設中でないか確認
        if ($territory->constructionQueues()->where('facility_type_id', $facilityType->id)->exists()) {
            return back()->withErrors(['error' => 'すでに建設中です']);
        }

        // 資源を消費
        $resource->food -= $cost['food'];
        $resource->wood -= $cost['wood'];
        $resource->gold -= $cost['gold'];
        $resource->stone -= $cost['stone'];
        $resource->save();

        // 建設キューに追加
        ConstructionQueue::create([
            'territory_id' => $territory->id,
            'facility_type_id' => $facilityType->id,
            'turns_remaining' => $cost['turns'],
        ]);

        return redirect()->route('game.internal')->with('success', '建設を開始しました');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Territory;
use App\Models\War;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WarController extends Controller
{
    /**
     * 攻撃可能な領地一覧を表示
     */
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();
        $myTerritory = $this->getCurrentTerritory($character);

        // 中立地を取得
        $neutralTerritories = Territory::whereNull('character_id')
            ->with(['troops.troopType', 'resource'])
            ->get();

        // 他プレイヤーの領地を取得
        $playerTerritories = Territory::whereNotNull('character_id')
            ->where('character_id', '!=', $character->id)
            ->with(['character', 'troops.troopType', 'resource'])
            ->get();

        return Inertia::render('Game/War/Index', [
            'myTerritory' => $myTerritory,
            'neutralTerritories' => $neutralTerritories,
            'playerTerritories' => $playerTerritories,
        ]);
    }

    /**
     * 現在選択中の領地を取得
     */
    private function getCurrentTerritory($character)
    {
        $territoryId = session('current_territory_id');

        if ($territoryId) {
            $territory = $character->territories()
                ->with(['troops.troopType', 'resource'])
                ->find($territoryId);

            if ($territory) {
                return $territory;
            }
        }

        $territory = $character->territories()
            ->with(['troops.troopType', 'resource'])
            ->where('is_capital', true)
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
            return $territory;
        }

        $territory = $character->territories()
            ->with(['troops.troopType', 'resource'])
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
        }

        return $territory;
    }

    /**
     * 攻撃準備画面
     */
    public function create(Territory $territory): Response
    {
        $character = auth()->user()->characters()->first();
        $myTerritory = $character->territories()
            ->with(['troops.troopType', 'resource'])
            ->first();

        $targetTerritory = $territory->load(['troops.troopType', 'resource', 'character']);

        return Inertia::render('Game/War/Attack', [
            'myTerritory' => $myTerritory,
            'targetTerritory' => $targetTerritory,
        ]);
    }

    /**
     * 攻撃を開始
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'attacker_territory_id' => 'required|exists:territories,id',
            'defender_territory_id' => 'required|exists:territories,id',
            'troops' => 'required|array',
            'troops.*.troop_type_id' => 'required|exists:troop_types,id',
            'troops.*.quantity' => 'required|integer|min:1',
        ]);

        $character = auth()->user()->characters()->first();
        $attackerTerritory = Territory::findOrFail($validated['attacker_territory_id']);
        $defenderTerritory = Territory::findOrFail($validated['defender_territory_id']);

        // 自分の領地か確認
        if ($attackerTerritory->character_id !== $character->id) {
            return back()->withErrors(['error' => '自分の領地ではありません']);
        }

        // 自分の領地を攻撃していないか確認
        if ($defenderTerritory->character_id === $character->id) {
            return back()->withErrors(['error' => '自分の領地は攻撃できません']);
        }

        // 本拠地を攻撃していないか確認
        if ($defenderTerritory->is_capital && $defenderTerritory->character_id !== null) {
            return back()->withErrors(['error' => '本拠地は攻撃できません']);
        }

        // 兵士が足りるか確認
        foreach ($validated['troops'] as $troopData) {
            $troop = $attackerTerritory->troops()
                ->where('troop_type_id', $troopData['troop_type_id'])
                ->first();

            if (!$troop || $troop->quantity < $troopData['quantity']) {
                return back()->withErrors(['error' => '兵士が不足しています']);
            }
        }

        // 戦争レコードを作成
        $war = War::create([
            'attacker_territory_id' => $attackerTerritory->id,
            'defender_territory_id' => $defenderTerritory->id,
            'status' => 'pending',
        ]);

        // 戦闘を開始・処理（applyLossesで自動的に損失が適用される）
        $war->start();
        $war->processBattle();

        return redirect()->route('war.show', $war->id);
    }

    /**
     * 戦闘結果を表示
     */
    public function show(War $war): Response
    {
        $war->load(['attackerTerritory.character', 'defenderTerritory.character']);

        $character = auth()->user()->characters()->first();

        // 自分が関係する戦争か確認
        if ($war->attackerTerritory->character_id !== $character->id &&
            $war->defenderTerritory->character_id !== $character->id) {
            abort(403);
        }

        return Inertia::render('Game/War/Result', [
            'war' => $war,
            'isAttacker' => $war->attackerTerritory->character_id === $character->id,
        ]);
    }
}

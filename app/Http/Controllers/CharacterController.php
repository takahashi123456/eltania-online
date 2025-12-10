<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Nation;
use App\Models\Resource;
use App\Models\Skill;
use App\Models\Territory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CharacterController extends Controller
{
    // キャラクター作成画面を表示
    public function create(): Response
    {
        $nations = Nation::all();
        return Inertia::render('Character/Create', [
            'nations' => $nations,
        ]);
    }

    // キャラクターを作成
    public function store(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:characters,name',
            'class' => 'required|in:warrior,mage,merchant,thief',
            'nation_id' => 'required|exists:nations,id',
        ]);

        // 職業別のステータスを取得
        $classStats = Character::getClassStats($validated['class']);

        // 選択された国のボーナスを取得
        $nation = Nation::findOrFail($validated['nation_id']);
        $nationBonuses = $nation->getStatBonuses();

        // キャラクター作成（国ボーナスを加算）
        $character = Character::create([
            'user_id' => auth()->id(),
            'nation_id' => $validated['nation_id'],
            'name' => $validated['name'],
            'class' => $validated['class'],
            'hp' => $classStats['max_hp'] + $nationBonuses['hp'],
            'max_hp' => $classStats['max_hp'] + $nationBonuses['hp'],
            'mp' => $classStats['max_mp'] + $nationBonuses['mp'],
            'max_mp' => $classStats['max_mp'] + $nationBonuses['mp'],
            'attack' => $classStats['attack'] + $nationBonuses['attack'],
            'magic_attack' => $classStats['magic_attack'] + $nationBonuses['magic_attack'],
            'defense' => $classStats['defense'] + $nationBonuses['defense'],
            'speed' => $classStats['speed'] + $nationBonuses['speed'],
            'hp_growth' => $classStats['hp_growth'],
            'mp_growth' => $classStats['mp_growth'],
            'attack_growth' => $classStats['attack_growth'],
            'magic_attack_growth' => $classStats['magic_attack_growth'],
            'defense_growth' => $classStats['defense_growth'],
            'speed_growth' => $classStats['speed_growth'],
        ]);

        // 初期領地を作成（本拠地として）
        $territory = Territory::create([
            'character_id' => $character->id,
            'name' => $character->name.'の領地',
            'x' => rand(1, 100),
            'y' => rand(1, 100),
            'is_capital' => true,
        ]);

        // 初期資源を作成
        Resource::create([
            'territory_id' => $territory->id,
        ]);

        // 初期スキルを付与
        $initialSkillNames = Character::getInitialSkills($validated['class']);
        if (!empty($initialSkillNames)) {
            $skills = Skill::whereIn('name', $initialSkillNames)->get();
            $character->skills()->attach($skills);
        }

        return redirect()->route('dashboard');
    }

    // ゲームメイン画面
    public function index(): Response
    {
        $character = auth()->user()->characters()->with(['territories.resource', 'territories.facilities.facilityType'])->first();

        if (! $character) {
            return redirect()->route('character.create');
        }

        $gameTurn = \App\Models\GameTurn::current();

        // 現在選択中の領地を取得
        $territory = $this->getCurrentTerritory($character);
        $totalProduction = $territory->getTotalProduction();

        // 装備込みの総合ステータスを取得
        $totalStats = $character->getTotalStats();

        return Inertia::render('Game/Dashboard', [
            'character' => $character,
            'currentTerritory' => $territory,
            'gameTurn' => [
                'current' => $gameTurn->turn_number,
                'nextTurnAt' => $gameTurn->next_turn_at->toIso8601String(),
            ],
            'totalProduction' => $totalProduction,
            'totalStats' => $totalStats,
        ]);
    }

    // 領地を切り替え
    public function switchTerritory(Request $request)
    {
        $validated = $request->validate([
            'territory_id' => 'required|exists:territories,id',
        ]);

        $character = auth()->user()->characters()->first();
        $territory = Territory::findOrFail($validated['territory_id']);

        // 自分の領地か確認
        if ($territory->character_id !== $character->id) {
            return back()->withErrors(['error' => '自分の領地ではありません']);
        }

        // セッションに保存
        session(['current_territory_id' => $territory->id]);

        return back();
    }

    // 現在選択中の領地を取得
    private function getCurrentTerritory($character)
    {
        $territoryId = session('current_territory_id');

        // セッションに保存されている領地を取得
        if ($territoryId) {
            $territory = $character->territories()
                ->with(['resource', 'facilities.facilityType'])
                ->find($territoryId);

            if ($territory) {
                return $territory;
            }
        }

        // セッションにない場合は本拠地を優先
        $territory = $character->territories()
            ->with(['resource', 'facilities.facilityType'])
            ->where('is_capital', true)
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
            return $territory;
        }

        // 本拠地がない場合は最初の領地
        $territory = $character->territories()
            ->with(['resource', 'facilities.facilityType'])
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
        }

        return $territory;
    }
}

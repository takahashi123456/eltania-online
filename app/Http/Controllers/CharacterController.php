<?php

namespace App\Http\Controllers;

use App\Models\Character;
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
        return Inertia::render('Character/Create');
    }

    // キャラクターを作成
    public function store(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:characters,name',
            'class' => 'required|in:warrior,mage,merchant,thief',
        ]);

        // 職業別のステータスを取得
        $classStats = Character::getClassStats($validated['class']);

        // キャラクター作成
        $character = Character::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'class' => $validated['class'],
            'hp' => $classStats['max_hp'],
            'max_hp' => $classStats['max_hp'],
            'mp' => $classStats['max_mp'],
            'max_mp' => $classStats['max_mp'],
            'attack' => $classStats['attack'],
            'magic_attack' => $classStats['magic_attack'],
            'defense' => $classStats['defense'],
            'speed' => $classStats['speed'],
            'hp_growth' => $classStats['hp_growth'],
            'mp_growth' => $classStats['mp_growth'],
            'attack_growth' => $classStats['attack_growth'],
            'magic_attack_growth' => $classStats['magic_attack_growth'],
            'defense_growth' => $classStats['defense_growth'],
            'speed_growth' => $classStats['speed_growth'],
        ]);

        // 初期領地を作成
        $territory = Territory::create([
            'character_id' => $character->id,
            'name' => $character->name.'の領地',
            'x' => rand(1, 100),
            'y' => rand(1, 100),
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

        // 領地の総生産量を取得
        $territory = $character->territories->first();
        $totalProduction = $territory->getTotalProduction();

        return Inertia::render('Game/Dashboard', [
            'character' => $character,
            'gameTurn' => [
                'current' => $gameTurn->turn_number,
                'nextTurnAt' => $gameTurn->next_turn_at->toIso8601String(),
            ],
            'totalProduction' => $totalProduction,
        ]);
    }
}

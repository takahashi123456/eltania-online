<?php

namespace App\Http\Controllers;

use App\Models\Battle;
use App\Models\MonsterType;
use App\Models\Skill;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BattleController extends Controller
{
    /**
     * モンスター一覧を表示
     */
    public function index()
    {
        $monsters = MonsterType::all();

        return Inertia::render('Game/Battle/Index', [
            'monsters' => $monsters,
        ]);
    }

    /**
     * 指定されたモンスターとの戦闘を開始
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'monster_type_id' => 'required|exists:monster_types,id',
        ]);

        $character = auth()->user()->characters()->first();

        if (! $character) {
            return redirect()->route('character.create');
        }

        // 進行中のバトルがあるかチェック
        $existingBattle = $character->battles()
            ->where('status', 'in_progress')
            ->first();

        if ($existingBattle) {
            return redirect()->route('game.battle.show', $existingBattle);
        }

        $monsterType = MonsterType::findOrFail($validated['monster_type_id']);

        // 装備込みの総合ステータスを取得
        $totalStats = $character->getTotalStats();

        // 新しいバトルを作成（装備込みのステータスを使用）
        $battle = Battle::create([
            'character_id' => $character->id,
            'monster_type_id' => $monsterType->id,
            'character_current_hp' => $totalStats['hp'],
            'character_max_hp' => $totalStats['max_hp'],
            'character_current_mp' => $totalStats['mp'],
            'character_max_mp' => $totalStats['max_mp'],
            'monster_current_hp' => $monsterType->hp,
            'monster_max_hp' => $monsterType->hp,
            'turn' => 1,
            'status' => 'in_progress',
            'log' => [],
        ]);

        return redirect()->route('game.battle.show', $battle);
    }

    /**
     * バトル画面を表示
     */
    public function show(Battle $battle)
    {
        $battle->load(['character.skills', 'monsterType']);

        // 他のユーザーのバトルにはアクセスできない
        if ($battle->character->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('Game/Battle/Arena', [
            'battle' => $battle,
        ]);
    }

    /**
     * プレイヤーの攻撃を実行
     */
    public function attack(Battle $battle)
    {
        // 他のユーザーのバトルには操作できない
        if ($battle->character->user_id !== auth()->id()) {
            abort(403);
        }

        // バトルが進行中でなければ操作できない
        if ($battle->status !== 'in_progress') {
            return redirect()->route('game.battle.show', $battle);
        }

        $character = $battle->character;

        // プレイヤーの攻撃
        $battle->playerAttack();

        // バトル終了判定
        if ($battle->isFinished()) {
            if ($battle->status === 'player_win') {
                $battle->processRewards();
            }
            // 戦闘後のキャラクターHPを保存
            $character->hp = $battle->character_current_hp;
            $character->save();
            return redirect()->route('game.battle.show', $battle);
        }

        // モンスターの攻撃
        $battle->monsterAttack();

        // 再度バトル終了判定
        if ($battle->isFinished()) {
            if ($battle->status === 'player_win') {
                $battle->processRewards();
            }
            // 戦闘後のキャラクターHPを保存
            $character->hp = $battle->character_current_hp;
            $character->save();
        }

        // ターンを進める
        $battle->turn += 1;
        $battle->save();

        // 戦闘中のキャラクターHPを保存
        $character->hp = $battle->character_current_hp;
        $character->save();

        return redirect()->route('game.battle.show', $battle);
    }

    /**
     * プレイヤーの魔法使用を実行
     */
    public function useMagic(Battle $battle, Request $request)
    {
        // 他のユーザーのバトルには操作できない
        if ($battle->character->user_id !== auth()->id()) {
            abort(403);
        }

        // バトルが進行中でなければ操作できない
        if ($battle->status !== 'in_progress') {
            return redirect()->route('game.battle.show', $battle);
        }

        $validated = $request->validate([
            'skill_id' => 'required|exists:skills,id',
        ]);

        $skill = Skill::findOrFail($validated['skill_id']);
        $character = $battle->character;

        // キャラクターがそのスキルを持っているか確認
        if (!$character->skills()->where('skills.id', $skill->id)->exists()) {
            abort(403, 'このスキルは習得していません');
        }

        // プレイヤーの魔法使用
        $battle->playerUseMagic($skill);

        // バトル終了判定
        if ($battle->isFinished()) {
            if ($battle->status === 'player_win') {
                $battle->processRewards();
            }
            // 戦闘後のキャラクターHPとMPを保存
            $character->hp = $battle->character_current_hp;
            $character->mp = $battle->character_current_mp;
            $character->save();
            return redirect()->route('game.battle.show', $battle);
        }

        // モンスターの攻撃
        $battle->monsterAttack();

        // 再度バトル終了判定
        if ($battle->isFinished()) {
            if ($battle->status === 'player_win') {
                $battle->processRewards();
            }
            // 戦闘後のキャラクターHPとMPを保存
            $character->hp = $battle->character_current_hp;
            $character->mp = $battle->character_current_mp;
            $character->save();
        }

        // ターンを進める
        $battle->turn += 1;
        $battle->save();

        // 戦闘中のキャラクターHPとMPを保存
        $character->hp = $battle->character_current_hp;
        $character->mp = $battle->character_current_mp;
        $character->save();

        return redirect()->route('game.battle.show', $battle);
    }

    /**
     * 戦闘から逃げる
     */
    public function flee(Battle $battle)
    {
        // 他のユーザーのバトルには操作できない
        if ($battle->character->user_id !== auth()->id()) {
            abort(403);
        }

        // バトルが進行中でなければ操作できない
        if ($battle->status !== 'in_progress') {
            return redirect()->route('game.battle.show', $battle);
        }

        // バトルを逃走状態に更新
        $battle->status = 'fled';
        $battle->save();

        // 戦闘の開始場所に応じて戻り先を変える
        if ($battle->source === 'dungeon') {
            return redirect()->route('dungeon.explore')->with('message', '戦闘から逃げました。');
        }

        return redirect()->route('game.dashboard')->with('message', '戦闘から逃げました。');
    }
}

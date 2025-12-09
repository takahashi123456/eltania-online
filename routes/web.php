<?php

use App\Http\Controllers\BattleController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\DungeonController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourceTransferController;
use App\Http\Controllers\TroopController;
use App\Http\Controllers\WarController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $character = auth()->user()->characters()->first();

    if (! $character) {
        return redirect()->route('character.create');
    }

    return redirect()->route('game.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // キャラクター関連
    Route::get('/character/create', [CharacterController::class, 'create'])->name('character.create');
    Route::post('/character', [CharacterController::class, 'store'])->name('character.store');
    Route::get('/game', [CharacterController::class, 'index'])->name('game.dashboard');
    Route::post('/game/territory/switch', [CharacterController::class, 'switchTerritory'])->name('territory.switch');
    // 内政管理
    Route::get('/game/internal', [FacilityController::class, 'index'])->name('game.internal');
    Route::post('/game/facility/construct', [FacilityController::class, 'construct'])->name('facility.construct');
    // 軍事管理
    Route::get('/game/military', [TroopController::class, 'index'])->name('game.military');
    Route::post('/game/troop/train', [TroopController::class, 'train'])->name('troop.train');
    // 資源輸送
    Route::get('/game/transfer', [ResourceTransferController::class, 'index'])->name('game.transfer');
    Route::post('/game/transfer', [ResourceTransferController::class, 'store'])->name('transfer.store');
    Route::delete('/game/transfer/{transfer}', [ResourceTransferController::class, 'cancel'])->name('transfer.cancel');
    // 戦争
    Route::get('/game/war', [WarController::class, 'index'])->name('war.index');
    Route::get('/game/war/attack/{territory}', [WarController::class, 'create'])->name('war.create');
    Route::post('/game/war/attack', [WarController::class, 'store'])->name('war.store');
    Route::get('/game/war/{war}', [WarController::class, 'show'])->name('war.show');
    // ダンジョン関連
    Route::get('/game/dungeon', [DungeonController::class, 'index'])->name('dungeon.index');
    Route::post('/game/dungeon/enter/{dungeonId}', [DungeonController::class, 'enter'])->name('dungeon.enter');
    Route::get('/game/dungeon/explore', [DungeonController::class, 'explore'])->name('dungeon.explore');
    Route::post('/game/dungeon/move', [DungeonController::class, 'move'])->name('dungeon.move');
    Route::post('/game/dungeon/rotate', [DungeonController::class, 'rotate'])->name('dungeon.rotate');
    Route::post('/game/dungeon/stair', [DungeonController::class, 'stair'])->name('dungeon.stair');
    Route::post('/game/dungeon/treasure', [DungeonController::class, 'treasure'])->name('dungeon.treasure');
    // 装備関連
    Route::get('/game/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::post('/game/equipment/equip', [EquipmentController::class, 'equip'])->name('equipment.equip');
    Route::post('/game/equipment/unequip', [EquipmentController::class, 'unequip'])->name('equipment.unequip');
    // バトル関連
    Route::get('/game/battle', [BattleController::class, 'index'])->name('game.battle');
    Route::post('/game/battle/start', [BattleController::class, 'start'])->name('game.battle.start');
    Route::get('/game/battle/{battle}', [BattleController::class, 'show'])->name('game.battle.show');
    Route::post('/game/battle/{battle}/attack', [BattleController::class, 'attack'])->name('game.battle.attack');
    Route::post('/game/battle/{battle}/magic', [BattleController::class, 'useMagic'])->name('game.battle.magic');
    Route::post('/game/battle/{battle}/flee', [BattleController::class, 'flee'])->name('game.battle.flee');
});

require __DIR__.'/auth.php';

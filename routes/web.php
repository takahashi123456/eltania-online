<?php

use App\Http\Controllers\BattleController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ProfileController;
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
    // 内政管理
    Route::get('/game/internal', [FacilityController::class, 'index'])->name('game.internal');
    Route::post('/game/facility/construct', [FacilityController::class, 'construct'])->name('facility.construct');
    // バトル関連
    Route::get('/game/battle', [BattleController::class, 'index'])->name('game.battle');
    Route::post('/game/battle/start', [BattleController::class, 'start'])->name('game.battle.start');
    Route::get('/game/battle/{battle}', [BattleController::class, 'show'])->name('game.battle.show');
    Route::post('/game/battle/{battle}/attack', [BattleController::class, 'attack'])->name('game.battle.attack');
    Route::post('/game/battle/{battle}/magic', [BattleController::class, 'useMagic'])->name('game.battle.magic');
    Route::post('/game/battle/{battle}/flee', [BattleController::class, 'flee'])->name('game.battle.flee');
});

require __DIR__.'/auth.php';

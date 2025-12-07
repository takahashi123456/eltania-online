<?php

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
});

require __DIR__.'/auth.php';

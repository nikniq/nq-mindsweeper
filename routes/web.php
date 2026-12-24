<?php

use App\Http\Controllers\AdventureScoreController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NikniqController;
use App\Http\Controllers\ScoreController;
use App\Models\AdventureScore;
use App\Models\Score;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

// Anyone can play; an account is only needed to appear on the leaderboard.
Route::get('/', fn () => view('game', [
    'difficulties' => Score::DIFFICULTIES,
    'journeys' => Cache::remember('front.journeys', 300, fn (): int => AdventureScore::count()),
]))->name('game');
Route::view('/adventure', 'adventure')->name('adventure');
Route::get('/leaderboard', [ScoreController::class, 'index'])->name('leaderboard');
Route::post('/scores', [ScoreController::class, 'store'])->middleware('throttle:30,1')->name('scores.store');
Route::post('/adventure/scores', [AdventureScoreController::class, 'store'])->middleware('throttle:10,1')->name('adventure.scores.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::get('/auth/nikniq', [NikniqController::class, 'redirect'])->name('nikniq.redirect');
    Route::get('/auth/nikniq/callback', [NikniqController::class, 'callback'])->name('nikniq.callback');
    Route::get('/auth/callback', [NikniqController::class, 'callback'])->name('nikniq.callback.short');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });
});

Route::patch('/name', [AuthController::class, 'rename'])->middleware(['auth', 'throttle:10,1'])->name('name.update');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

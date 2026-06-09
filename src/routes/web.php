<?php

use App\Http\Controllers\FantasyController;
use App\Http\Controllers\LeaderboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('leaderboard');
});

// WSOP Fantasy - team selection
Route::get('/fantasy/create', [FantasyController::class, 'create'])->name('fantasy.create');
Route::post('/fantasy/store', [FantasyController::class, 'store'])->name('fantasy.store');

// Leaderboard
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

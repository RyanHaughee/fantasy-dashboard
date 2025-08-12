<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SleeperApiController;

Route::get('/', function () {
    return view('welcome');
});

// Sleeper API routes
Route::prefix('api/sleeper')->group(function () {
    Route::get('/user/search', [SleeperApiController::class, 'getUserByUsername']);
    Route::get('/user/{userId}', [SleeperApiController::class, 'getUserById']);
    Route::get('/user/{userId}/leagues', [SleeperApiController::class, 'getUserLeagues']);
    Route::get('/league/{leagueId}', [SleeperApiController::class, 'getLeague']);
    Route::get('/league/{leagueId}/rosters', [SleeperApiController::class, 'getLeagueRosters']);
    Route::get('/players', [SleeperApiController::class, 'getAllPlayers']);
    Route::get('/player/{playerId}', [SleeperApiController::class, 'getPlayer']);
    Route::get('/cache/stats', [SleeperApiController::class, 'getCacheStats']);
    Route::post('/cache/clear', [SleeperApiController::class, 'clearCache']);
});

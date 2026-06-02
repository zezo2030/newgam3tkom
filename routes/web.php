<?php

use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\GamePlayController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LeaderboardWebController;
use App\Http\Controllers\Web\LiveGameRoomController;
use App\Http\Controllers\Web\PathController;
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/leaderboard', [LeaderboardWebController::class, 'index'])->name('leaderboard');

/*
|--------------------------------------------------------------------------
| Auth routes (web session)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login'])->middleware('throttle:auth');

    Route::get('/signup', [AuthWebController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [AuthWebController::class, 'signup'])->middleware('throttle:auth');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/path/{slug}', [PathController::class, 'show'])->name('path.show');
    Route::get('/path/{slug}/{categoryId}', [CategoryController::class, 'show'])->name('category.show');
    Route::get('/game/{id}', [GamePlayController::class, 'show'])->name('game.show');

    Route::post('/game/{id}/live-room', [LiveGameRoomController::class, 'store'])->name('live-rooms.store');
    Route::get('/rooms/{code}', [LiveGameRoomController::class, 'show'])->name('live-rooms.show');
    Route::post('/rooms/{code}/start', [LiveGameRoomController::class, 'start'])->name('live-rooms.start');
    Route::get('/rooms/{code}/state', [LiveGameRoomController::class, 'state'])->name('live-rooms.state');
    Route::post('/rooms/{code}/answer', [LiveGameRoomController::class, 'answer'])->name('live-rooms.answer');
});

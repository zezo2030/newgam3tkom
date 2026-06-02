<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Admin\AdminGameController;
use App\Http\Controllers\Api\Admin\AdminQuestionController;
use App\Http\Controllers\Api\Admin\AdminRouteController;
use App\Http\Controllers\Api\Admin\AdminSeasonController;
use App\Http\Controllers\Api\Admin\AdminStatsController;
use App\Http\Controllers\Api\Admin\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\SubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public catalog endpoints (no auth required)
| Contract: specs/001-jamatkom-platform/contracts/rest-api.md
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:api')->group(function () {
    Route::get('/routes', [RouteController::class, 'index']);
    Route::get('/routes/{slug}', [RouteController::class, 'show']);
    Route::get('/routes/{slug}/categories', [RouteController::class, 'categories']);

    Route::get('/categories/{id}/games', [CategoryController::class, 'games']);

    Route::get('/games/{id}', [GameController::class, 'show']);

    Route::get('/leaderboard', [LeaderboardController::class, 'index']);
    Route::get('/activity/live', [ActivityController::class, 'live']);
});

// Submit answers — auth optional (contracts/rest-api.md); rate-limited (FR-029)
Route::post('/games/{id}/submit', [SubmissionController::class, 'submit'])
    ->middleware('throttle:submit');

/*
|--------------------------------------------------------------------------
| Authentication endpoints (rate-limited)
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:auth')->group(function () {
    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [MeController::class, 'me']);
    Route::get('/me/progress', [MeController::class, 'progress']);
});

/*
|--------------------------------------------------------------------------
| Admin endpoints — auth + admin role required (FR-020, FR-030)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Catalog CRUD
    Route::apiResource('routes', AdminRouteController::class);
    Route::apiResource('categories', AdminCategoryController::class);
    Route::apiResource('games', AdminGameController::class);
    Route::apiResource('questions', AdminQuestionController::class);

    // User management
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::put('/users/{id}', [AdminUserController::class, 'update']);

    // Seasons / tournaments
    Route::apiResource('seasons', AdminSeasonController::class);

    // Stats overview
    Route::get('/stats', [AdminStatsController::class, 'index']);
});

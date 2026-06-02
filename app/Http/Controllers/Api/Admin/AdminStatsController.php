<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Http\JsonResponse;

class AdminStatsController extends Controller
{
    /**
     * Contract: GET /api/admin/stats → 200 { data: { total_users, games_played_today, points_awarded_today } }
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_users' => User::count(),
                'games_played_today' => UserProgress::whereDate('completed_at', today())->count(),
                'points_awarded_today' => (int) UserProgress::whereDate('completed_at', today())->sum('points_awarded'),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function __construct(private readonly LeaderboardService $leaderboard) {}

    /**
     * Global all-time leaderboard.
     * Contract: GET /api/leaderboard?limit=50 → 200 { data: [ { rank, user_id, name, avatar, total_points } ] }
     */
    public function index(Request $request): JsonResponse
    {
        $limit = max(1, min((int) $request->query('limit', 50), 200));

        return response()->json([
            'data' => $this->leaderboard->getRanked($limit),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    /**
     * Return the authenticated user's profile data.
     * Contract: GET /api/me → 200 { data: { id, name, email, avatar, total_points, current_streak, role } }
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'total_points' => $user->total_points,
                'current_streak' => $user->current_streak,
                'role' => $user->role,
            ],
        ]);
    }

    /**
     * Return the user's completed games with points and streak.
     * Contract: GET /api/me/progress → 200 { data: { total_points, current_streak, completed: [...] } }
     */
    public function progress(Request $request): JsonResponse
    {
        $user = $request->user();

        $completed = $user->progress()
            ->with('game:id,title')
            ->orderByDesc('completed_at')
            ->get()
            ->map(fn ($p) => [
                'game_id' => $p->game_id,
                'game_title' => $p->game?->title,
                'score' => $p->score,
                'points_awarded' => $p->points_awarded,
                'completed_at' => $p->completed_at?->toIso8601String(),
            ]);

        return response()->json([
            'data' => [
                'total_points' => $user->total_points,
                'current_streak' => $user->current_streak,
                'completed' => $completed,
            ],
        ]);
    }
}

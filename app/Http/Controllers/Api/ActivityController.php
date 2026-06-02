<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Live activity feed, newest first.
     * Contract: GET /api/activity/live?limit=20 → 200 { data: [ { id, type, user:{id,name,avatar}, ref_label, created_at } ] }
     */
    public function live(Request $request): JsonResponse
    {
        $limit = max(1, min((int) $request->query('limit', 20), 100));

        $activities = Activity::with('user:id,name,avatar')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn ($activity) => [
                'id' => $activity->id,
                'type' => $activity->type,
                'user' => [
                    'id' => $activity->user?->id,
                    'name' => $activity->user?->name,
                    'avatar' => $activity->user?->avatar,
                ],
                'ref_label' => $activity->ref_label,
                'created_at' => $activity->created_at,
            ]);

        return response()->json(['data' => $activities]);
    }
}

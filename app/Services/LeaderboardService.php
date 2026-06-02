<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class LeaderboardService
{
    private const CACHE_KEY = 'leaderboard';

    private const CACHE_TTL = 60;

    /**
     * Return the top N users ranked by total_points descending.
     * Results are cached for CACHE_TTL seconds and invalidated on each game completion.
     */
    public function getRanked(int $limit = 50): Collection
    {
        $all = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return User::where('is_enabled', true)
                ->orderByDesc('total_points')
                ->limit(200)
                ->get(['id', 'name', 'avatar', 'total_points'])
                ->values()
                ->map(fn ($user, $index) => [
                    'rank' => $index + 1,
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->avatar,
                    'total_points' => $user->total_points,
                ]);
        });

        return $all->take($limit);
    }

    public function invalidate(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}

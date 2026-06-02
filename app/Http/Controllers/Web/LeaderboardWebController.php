<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Services\LeaderboardService;
use Illuminate\View\View;

class LeaderboardWebController extends Controller
{
    public function __construct(private readonly LeaderboardService $leaderboard) {}

    public function index(): View
    {
        $leaders = $this->leaderboard->getRanked(50);

        $recent = Activity::with('user:id,name,avatar')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('leaderboard', compact('leaders', 'recent'));
    }
}

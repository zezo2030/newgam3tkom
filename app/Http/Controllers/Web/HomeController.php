<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use App\Services\LeaderboardService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly LeaderboardService $leaderboard) {}

    public function index(): View
    {
        $paths = Path::orderBy('sort_order')->get();
        $leaders = $this->leaderboard->getRanked(3);
        $recent = Activity::with('user:id,name,avatar')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $stats = [
            'paths' => $paths->count(),
            'games' => Game::count(),
            'questions' => Question::count(),
            'categories' => Category::count(),
        ];

        return view('home', [
            'paths' => $paths,
            'navPaths' => $paths,
            'leaders' => $leaders,
            'recent' => $recent,
            'stats' => $stats,
        ]);
    }
}

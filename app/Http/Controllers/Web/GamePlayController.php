<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Path;
use Illuminate\View\View;

class GamePlayController extends Controller
{
    public function show(int $id): View
    {
        $game = Game::with([
            'questions' => fn ($q) => $q->orderBy('sort_order'),
            'category.path',
        ])->findOrFail($id);

        $navPaths = Path::orderBy('sort_order')->get();

        return view('game', compact('game', 'navPaths'));
    }
}

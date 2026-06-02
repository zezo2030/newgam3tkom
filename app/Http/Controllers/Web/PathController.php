<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Path;
use Illuminate\View\View;

class PathController extends Controller
{
    public function show(string $slug): View
    {
        $path = Path::where('slug', $slug)
            ->with([
                'categories' => fn ($q) => $q->orderBy('sort_order'),
                'categories.games' => fn ($q) => $q->where('is_published', true)
                    ->withCount('questions')
                    ->orderBy('sort_order'),
            ])
            ->firstOrFail();
        $navPaths = Path::orderBy('sort_order')->get();

        return view('path', compact('path', 'navPaths'));
    }
}

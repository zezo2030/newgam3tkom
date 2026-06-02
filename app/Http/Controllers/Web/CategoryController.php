<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Path;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $slug, int $categoryId): View
    {
        $path = Path::where('slug', $slug)->firstOrFail();
        $category = Category::where('id', $categoryId)
            ->where('path_id', $path->id)
            ->with(['games' => fn ($q) => $q->where('is_published', true)
                ->withCount('questions')
                ->orderBy('sort_order')])
            ->firstOrFail();
        $navPaths = Path::orderBy('sort_order')->get();

        return view('category', compact('path', 'category', 'navPaths'));
    }
}

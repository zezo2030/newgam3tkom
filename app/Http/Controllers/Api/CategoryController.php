<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    private const TTL = 60;

    public function games(int $id): JsonResponse
    {
        // Verify category exists before caching (to return 404 correctly).
        $category = Category::findOrFail($id);

        $v = Cache::get('catalog.version', 1);
        $games = Cache::remember("catalog.v{$v}.category.{$id}.games", self::TTL, function () use ($category) {
            return $category->games()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get();
        });

        return response()->json(['data' => GameResource::collection($games)]);
    }
}

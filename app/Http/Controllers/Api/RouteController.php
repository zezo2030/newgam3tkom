<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PathResource;
use App\Models\Path;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class RouteController extends Controller
{
    private const TTL = 60;

    public function index(): AnonymousResourceCollection
    {
        $v = Cache::get('catalog.version', 1);
        $paths = Cache::remember("catalog.v{$v}.routes", self::TTL, function () {
            return Path::orderBy('sort_order')->get();
        });

        return PathResource::collection($paths);
    }

    public function show(string $slug): JsonResponse
    {
        $v = Cache::get('catalog.version', 1);
        $path = Cache::remember("catalog.v{$v}.path.{$slug}", self::TTL, function () use ($slug) {
            return Path::where('slug', $slug)->firstOrFail();
        });

        return response()->json(['data' => new PathResource($path)]);
    }

    public function categories(string $slug): JsonResponse
    {
        $v = Cache::get('catalog.version', 1);
        $path = Cache::remember("catalog.v{$v}.path.{$slug}", self::TTL, function () use ($slug) {
            return Path::where('slug', $slug)->firstOrFail();
        });

        $categories = Cache::remember("catalog.v{$v}.path.{$slug}.categories", self::TTL, function () use ($path) {
            return $path->categories;
        });

        return response()->json([
            'data' => CategoryResource::collection($categories),
        ]);
    }
}

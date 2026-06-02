<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    /**
     * Contract: GET /api/admin/categories → 200 { data: [ Category ] }
     */
    public function index(): JsonResponse
    {
        $categories = Category::with('path:id,label')->withCount('games')->orderBy('sort_order')->get();

        return response()->json(['data' => $categories]);
    }

    /**
     * Contract: POST /api/admin/categories → 201 { data: Category }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'path_id' => 'required|integer|exists:paths,id',
            'name' => 'required|string|max:150',
            'icon' => 'nullable|string|max:16',
            'color_from' => 'nullable|string|max:9',
            'color_to' => 'nullable|string|max:9',
            'badge' => 'nullable|string|max:60',
            'players_label' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category = Category::create($validated);

        return response()->json(['data' => $category->load('path:id,label')], 201);
    }

    /**
     * Contract: GET /api/admin/categories/{id} → 200 { data: Category }
     */
    public function show(int $id): JsonResponse
    {
        $category = Category::with('path:id,label')->withCount('games')->findOrFail($id);

        return response()->json(['data' => $category]);
    }

    /**
     * Contract: PUT /api/admin/categories/{id} → 200 { data: Category }
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'path_id' => 'sometimes|required|integer|exists:paths,id',
            'name' => 'sometimes|required|string|max:150',
            'icon' => 'nullable|string|max:16',
            'color_from' => 'nullable|string|max:9',
            'color_to' => 'nullable|string|max:9',
            'badge' => 'nullable|string|max:60',
            'players_label' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category->update($validated);

        return response()->json(['data' => $category->fresh()->load('path:id,label')]);
    }

    /**
     * Contract: DELETE /api/admin/categories/{id} → 200 { data: { deleted_id, dependents } } (FR-022)
     */
    public function destroy(int $id): JsonResponse
    {
        $category = Category::withCount('games')->findOrFail($id);

        $dependents = ['games_count' => $category->games_count];

        $category->delete();

        return response()->json([
            'data' => [
                'deleted_id' => $id,
                'dependents' => $dependents,
            ],
        ]);
    }
}

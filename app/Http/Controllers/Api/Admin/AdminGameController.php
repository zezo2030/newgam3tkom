<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminGameController extends Controller
{
    /**
     * Contract: GET /api/admin/games → 200 { data: [ Game ] }
     */
    public function index(): JsonResponse
    {
        $games = Game::with('category:id,name')->withCount('questions')->orderBy('sort_order')->get();

        return response()->json(['data' => $games]);
    }

    /**
     * Contract: POST /api/admin/games → 201 { data: Game }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'title' => 'required|string|max:200',
            'icon' => 'nullable|string|max:16',
            'points' => 'nullable|integer|min:0',
            'type' => 'required|in:quiz,timed,pvp,tournament',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $game = Game::create($validated);

        return response()->json(['data' => $game->load('category:id,name')], 201);
    }

    /**
     * Contract: GET /api/admin/games/{id} → 200 { data: Game }
     */
    public function show(int $id): JsonResponse
    {
        $game = Game::with('category:id,name')->withCount('questions')->findOrFail($id);

        return response()->json(['data' => $game]);
    }

    /**
     * Contract: PUT /api/admin/games/{id} → 200 { data: Game }
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $game = Game::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|required|integer|exists:categories,id',
            'title' => 'sometimes|required|string|max:200',
            'icon' => 'nullable|string|max:16',
            'points' => 'nullable|integer|min:0',
            'type' => 'sometimes|required|in:quiz,timed,pvp,tournament',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $game->update($validated);

        return response()->json(['data' => $game->fresh()->load('category:id,name')]);
    }

    /**
     * Contract: DELETE /api/admin/games/{id} → 200 { data: { deleted_id } }
     */
    public function destroy(int $id): JsonResponse
    {
        $game = Game::findOrFail($id);
        $game->delete();

        return response()->json(['data' => ['deleted_id' => $id]]);
    }
}

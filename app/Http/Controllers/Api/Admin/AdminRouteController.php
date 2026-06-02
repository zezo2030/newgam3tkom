<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Path;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminRouteController extends Controller
{
    /**
     * Contract: GET /api/admin/routes → 200 { data: [ Path ] }
     */
    public function index(): JsonResponse
    {
        $paths = Path::withCount('categories')->orderBy('sort_order')->get();

        return response()->json(['data' => $paths]);
    }

    /**
     * Contract: POST /api/admin/routes → 201 { data: Path }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:80|unique:paths,slug|regex:/^[a-z0-9\-]+$/',
            'label' => 'required|string|max:120',
            'emoji' => 'nullable|string|max:16',
            'title' => 'nullable|string|max:200',
            'intro' => 'nullable|string',
            'brand_color_a' => 'nullable|string|max:9',
            'brand_color_b' => 'nullable|string|max:9',
            'brand_color_c' => 'nullable|string|max:9',
            'popular' => 'nullable|array',
            'steps' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path = Path::create($validated);

        return response()->json(['data' => $path], 201);
    }

    /**
     * Contract: GET /api/admin/routes/{id} → 200 { data: Path }
     */
    public function show(int $id): JsonResponse
    {
        $path = Path::withCount('categories')->findOrFail($id);

        return response()->json(['data' => $path]);
    }

    /**
     * Contract: PUT /api/admin/routes/{id} → 200 { data: Path }
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $path = Path::findOrFail($id);

        $validated = $request->validate([
            'slug' => ['sometimes', 'required', 'string', 'max:80', Rule::unique('paths', 'slug')->ignore($id), 'regex:/^[a-z0-9\-]+$/'],
            'label' => 'sometimes|required|string|max:120',
            'emoji' => 'nullable|string|max:16',
            'title' => 'nullable|string|max:200',
            'intro' => 'nullable|string',
            'brand_color_a' => 'nullable|string|max:9',
            'brand_color_b' => 'nullable|string|max:9',
            'brand_color_c' => 'nullable|string|max:9',
            'popular' => 'nullable|array',
            'steps' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path->update($validated);

        return response()->json(['data' => $path->fresh()]);
    }

    /**
     * Contract: DELETE /api/admin/routes/{id} → 200 { data: { deleted_id, dependents } } (FR-022)
     * Returns dependent counts before cascade deletion so the dashboard can surface a warning.
     */
    public function destroy(int $id): JsonResponse
    {
        $path = Path::withCount('categories')->findOrFail($id);

        $dependents = [
            'categories_count' => $path->categories_count,
        ];

        $path->delete();

        return response()->json([
            'data' => [
                'deleted_id' => $id,
                'dependents' => $dependents,
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Season;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSeasonController extends Controller
{
    /**
     * Contract: GET /api/admin/seasons → 200 { data: [ Season ] }
     */
    public function index(): JsonResponse
    {
        return response()->json(['data' => Season::orderByDesc('starts_at')->get()]);
    }

    /**
     * Contract: POST /api/admin/seasons → 201 { data: Season }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validated($request);

        $season = Season::create($validated);

        return response()->json(['data' => $season], 201);
    }

    /**
     * Contract: GET /api/admin/seasons/{id} → 200 { data: Season }
     */
    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => Season::findOrFail($id)]);
    }

    /**
     * Contract: PUT /api/admin/seasons/{id} → 200 { data: Season }
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $season = Season::findOrFail($id);

        $validated = $this->validated($request);
        $season->update($validated);

        return response()->json(['data' => $season->fresh()]);
    }

    /**
     * Contract: DELETE /api/admin/seasons/{id} → 204
     */
    public function destroy(int $id): JsonResponse
    {
        Season::findOrFail($id)->delete();

        return response()->json(null, 204);
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'status' => 'sometimes|required|in:upcoming,active,ended',
        ]);
    }
}

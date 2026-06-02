<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * User management endpoints — full implementation in Phase 7 (T078).
 * Stubs are present so routes compile; essential list/update is implemented here.
 */
class AdminUserController extends Controller
{
    /**
     * Contract: GET /api/admin/users?q= → 200 { data: [ User ] }
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::query()->withCount('progress');

        if ($q = $request->query('q')) {
            $query->where(function ($q2) use ($q) {
                $q2->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderByDesc('total_points')->paginate(20);

        return response()->json($users);
    }

    /**
     * Contract: PUT /api/admin/users/{id} → 200 { data: User }
     * Only `role` and `is_enabled` are editable by admins.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role' => 'sometimes|required|in:player,admin',
            'is_enabled' => 'sometimes|required|boolean',
        ]);

        $user->update($validated);

        return response()->json(['data' => $user->fresh()]);
    }
}

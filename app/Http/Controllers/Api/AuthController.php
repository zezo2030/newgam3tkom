<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Register a new player account and return a Sanctum token.
     * Contract: POST /api/auth/signup → 201 { data: { user, token } }
     */
    public function signup(SignupRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'role' => 'player',
        ]);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $this->userShape($user),
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Authenticate and return a Sanctum token.
     * Contract: POST /api/auth/login → 200 { data: { user, token } } | 401 | 403
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json(['message' => 'بيانات الاعتماد غير صحيحة.'], 401);
        }

        if (! $user->is_enabled) {
            return response()->json(['message' => 'هذا الحساب معطَّل. تواصل مع الدعم.'], 403);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $this->userShape($user),
                'token' => $token,
            ],
        ]);
    }

    /**
     * Revoke the current API token.
     * Contract: POST /api/auth/logout → 204
     */
    public function logout(Request $request): JsonResponse
    {
        if ($plain = $request->bearerToken()) {
            PersonalAccessToken::findToken($plain)?->delete();
        } elseif ($token = $request->user()?->currentAccessToken()) {
            $token->delete();
        }

        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json(null, 204);
    }

    /** @return array<string, mixed> */
    private function userShape(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'total_points' => $user->total_points,
            'current_streak' => $user->current_streak,
            'role' => $user->role,
        ];
    }
}

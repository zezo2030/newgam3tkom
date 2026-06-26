<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Http\Resources\QuestionResource;
use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class GameController extends Controller
{
    private const TTL = 60;

    /** Return game details with its questions — correct_index never included (FR-007). */
    public function show(int $id): JsonResponse
    {
        // Verify game exists before caching (to return 404 correctly).
        // Disabled games are hidden completely from the public API.
        $game = Game::where('is_published', true)
            ->with(['questions' => fn ($q) => $q->orderBy('sort_order')])
            ->findOrFail($id);

        $v = Cache::get('catalog.version', 1);
        $data = Cache::remember("catalog.v{$v}.game.{$id}", self::TTL, function () use ($game) {
            $gameData = (new GameResource($game))->toArray(request());
            $gameData['questions'] = QuestionResource::collection($game->questions)->toArray(request());

            return $gameData;
        });

        return response()->json(['data' => $data]);
    }
}

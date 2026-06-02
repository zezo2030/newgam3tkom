<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitGameRequest;
use App\Models\Activity;
use App\Models\Game;
use App\Models\UserProgress;
use App\Services\LeaderboardService;
use App\Services\ScoringService;
use App\Services\StreakService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SubmissionController extends Controller
{
    public function __construct(
        private readonly ScoringService $scoring,
        private readonly StreakService $streak,
        private readonly LeaderboardService $leaderboard,
    ) {}

    /**
     * Score submitted answers and persist progress for authenticated users.
     * Contract: POST /api/games/{id}/submit → 200 { data: { score, total_questions, points_earned, points_awarded, is_first_completion, correct_answers } }
     */
    public function submit(SubmitGameRequest $request, int $id): JsonResponse
    {
        $game = Game::findOrFail($id);
        $result = $this->scoring->score($game, $request->input('answers', []));

        $pointsAwarded = 0;
        $isFirstCompletion = false;

        if ($request->user()) {
            [$pointsAwarded, $isFirstCompletion] = $this->persistProgress($request, $game, $result);
        }

        return response()->json([
            'data' => [
                'score' => $result['score'],
                'total_questions' => $result['total_questions'],
                'points_earned' => $result['points_earned'],
                'points_awarded' => $pointsAwarded,
                'is_first_completion' => $isFirstCompletion,
                'correct_answers' => $result['correct_answers'],
            ],
        ]);
    }

    /**
     * Persist a UserProgress row and update the user's totals inside a transaction.
     * First-completion guard: only one concurrent submit can win the first-completion flag
     * because we check inside a serializable-level lock (data-model.md §6 / T087 note).
     *
     * @return array{0: int, 1: bool} [points_awarded, is_first_completion]
     */
    private function persistProgress(Request $request, Game $game, array $result): array
    {
        $outcome = DB::transaction(function () use ($request, $game, $result) {
            $user = $request->user();

            // Check for an existing completion with a row-level lock to prevent race conditions.
            $alreadyCompleted = UserProgress::where('user_id', $user->id)
                ->where('game_id', $game->id)
                ->lockForUpdate()
                ->exists();

            $isFirstCompletion = ! $alreadyCompleted;
            $pointsAwarded = $isFirstCompletion ? $result['points_earned'] : 0;

            // Update streak before creating the progress row so streak_count is current.
            $this->streak->update($user);

            $completedAt = $this->progressCompletedAt($user->id, $game->id);

            UserProgress::create([
                'user_id' => $user->id,
                'game_id' => $game->id,
                'score' => $result['score'],
                'points_awarded' => $pointsAwarded,
                'is_first_completion' => $isFirstCompletion,
                'streak_count' => $user->current_streak,
                'completed_at' => $completedAt,
            ]);

            if ($pointsAwarded > 0) {
                $user->increment('total_points', $pointsAwarded);
            }

            $user->save(); // persist streak fields updated by StreakService

            Activity::create([
                'user_id' => $user->id,
                'type' => 'game_completed',
                'ref_id' => $game->id,
                'ref_label' => $game->title,
            ]);

            return [$pointsAwarded, $isFirstCompletion];
        });

        $this->leaderboard->invalidate();

        return $outcome;
    }

    /** Timestamp for a new progress row; avoids unique (user, game, completed_at) collisions on replays. */
    private function progressCompletedAt(int $userId, int $gameId): Carbon
    {
        $latest = UserProgress::query()
            ->where('user_id', $userId)
            ->where('game_id', $gameId)
            ->max('completed_at');

        if ($latest !== null) {
            return Carbon::parse($latest)->addSecond();
        }

        return now();
    }
}

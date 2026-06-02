<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameRoom;
use App\Models\GameRoomAnswer;
use App\Models\Path;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LiveGameRoomController extends Controller
{
    public function store(Request $request, int $gameId): RedirectResponse
    {
        $game = Game::withCount('questions')->findOrFail($gameId);

        if (! $game->is_playable) {
            return back()->with('error', 'هذه اللعبة تحتاج أسئلة قبل إنشاء غرفة مباشرة.');
        }

        $room = DB::transaction(function () use ($request, $game) {
            do {
                $code = Str::upper(Str::random(6));
            } while (GameRoom::where('code', $code)->exists());

            $room = GameRoom::create([
                'game_id' => $game->id,
                'code' => $code,
                'status' => 'waiting',
            ]);

            $room->participants()->create([
                'user_id' => $request->user()->id,
                'name' => $request->user()->name,
                'joined_at' => now(),
            ]);

            return $room;
        });

        return redirect()->route('live-rooms.show', $room->code);
    }

    public function show(Request $request, string $code): View
    {
        $room = $this->room($code);
        $user = $request->user();
        $participant = $room->participants->firstWhere('user_id', $user->id);

        if (! $participant && $room->status === 'waiting') {
            $participant = $room->participants()->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'joined_at' => now(),
            ]);
            $room->load('participants');
        }

        $navPaths = Path::orderBy('sort_order')->get();

        return view('live-room', compact('room', 'participant', 'navPaths'));
    }

    public function start(Request $request, string $code): JsonResponse
    {
        $room = $this->room($code);
        $this->participantOrFail($request, $room);

        if ($room->status === 'waiting') {
            $room->update([
                'status' => 'playing',
                'started_at' => now(),
                'current_question_index' => 0,
            ]);
        }

        return $this->state($request, $code);
    }

    public function state(Request $request, string $code): JsonResponse
    {
        $room = $this->room($code);
        $participant = $this->participantOrFail($request, $room);
        $questions = $room->game->questions()->get();
        $current = $questions->get($room->current_question_index);

        return response()->json([
            'data' => [
                'code' => $room->code,
                'status' => $room->status,
                'current_question_index' => $room->current_question_index,
                'total_questions' => $questions->count(),
                'me' => [
                    'id' => $participant->id,
                    'score' => $participant->score,
                    'answered_count' => $participant->answered_count,
                ],
                'participants' => $room->participants->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'score' => $p->score,
                    'answered_count' => $p->answered_count,
                ])->values(),
                'question' => $room->status === 'playing' && $current ? [
                    'id' => $current->id,
                    'text' => $current->text,
                    'options' => $current->options,
                    'points' => $current->points,
                    'time_limit' => $current->time_limit,
                ] : null,
                'answered_current' => $current
                    ? GameRoomAnswer::where('game_room_participant_id', $participant->id)
                        ->where('question_id', $current->id)
                        ->exists()
                    : false,
            ],
        ]);
    }

    public function answer(Request $request, string $code): JsonResponse
    {
        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'selected_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $room = $this->room($code);
        $participant = $this->participantOrFail($request, $room);

        if ($room->status !== 'playing') {
            abort(422, 'الغرفة ليست في وضع اللعب الآن.');
        }

        DB::transaction(function () use ($room, $participant, $validated) {
            $room->refresh();
            $questions = $room->game->questions()->get();
            $current = $questions->get($room->current_question_index);

            if (! $current || (int) $validated['question_id'] !== (int) $current->id) {
                abort(422, 'هذا السؤال ليس السؤال الحالي في الغرفة.');
            }

            $selectedIndex = $validated['selected_index'] ?? null;
            $correctIndex = $current->getAttribute('correct_index');
            $isCorrect = $selectedIndex !== null && (int) $selectedIndex === (int) $correctIndex;

            $answer = GameRoomAnswer::firstOrCreate(
                [
                    'game_room_participant_id' => $participant->id,
                    'question_id' => $current->id,
                ],
                [
                    'game_room_id' => $room->id,
                    'selected_index' => $selectedIndex,
                    'is_correct' => $isCorrect,
                    'points_awarded' => $isCorrect ? (int) $current->points : 0,
                ]
            );

            if ($answer->wasRecentlyCreated) {
                $participant->increment('answered_count');

                if ($answer->points_awarded > 0) {
                    $participant->increment('score', $answer->points_awarded);
                }
            }

            $answersForCurrent = GameRoomAnswer::where('game_room_id', $room->id)
                ->where('question_id', $current->id)
                ->count();
            $participantsCount = $room->participants()->count();

            if ($participantsCount > 0 && $answersForCurrent >= $participantsCount) {
                if ($room->current_question_index + 1 >= $questions->count()) {
                    $room->update(['status' => 'finished', 'finished_at' => now()]);
                } else {
                    $room->increment('current_question_index');
                }
            }
        });

        return $this->state($request, $code);
    }

    private function room(string $code): GameRoom
    {
        return GameRoom::where('code', Str::upper($code))
            ->with(['game.category.path', 'participants'])
            ->firstOrFail();
    }

    private function participantOrFail(Request $request, GameRoom $room)
    {
        $participant = $room->participants->firstWhere('user_id', $request->user()->id);

        if (! $participant) {
            abort(403, 'يجب الانضمام للغرفة قبل اللعب.');
        }

        return $participant;
    }
}

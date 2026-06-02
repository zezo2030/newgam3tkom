<?php

namespace App\Services;

use App\Models\Game;

class ScoringService
{
    /**
     * Score a submitted answer set against the game's questions.
     *
     * @param  array<array{question_id: int, selected_index: int|null}>  $answers
     * @return array{
     *     score: int,
     *     total_questions: int,
     *     points_earned: int,
     *     correct_answers: array<array{question_id: int, correct_index: int}>
     * }
     */
    public function score(Game $game, array $answers): array
    {
        $questions = $game->questions()
            ->select(['id', 'correct_index', 'points'])
            ->get()
            ->keyBy('id');

        // Index answers by question_id for O(1) lookup.
        $answerMap = collect($answers)->keyBy('question_id');

        $score = 0;
        $pointsEarned = 0;
        $correctAnswers = [];

        foreach ($questions as $question) {
            $answer = $answerMap->get($question->id);
            $selectedIndex = $answer['selected_index'] ?? null; // null = unanswered → incorrect (FR-009a)

            // $hidden only affects JSON serialization; direct property access always works.
            $correctIndex = $question->getAttribute('correct_index');

            if ($selectedIndex !== null && (int) $selectedIndex === (int) $correctIndex) {
                $score++;
                $pointsEarned += $question->points;
                $correctAnswers[] = [
                    'question_id' => $question->id,
                    'correct_index' => (int) $correctIndex,
                ];
            }
        }

        return [
            'score' => $score,
            'total_questions' => $questions->count(),
            'points_earned' => $pointsEarned,
            'correct_answers' => $correctAnswers,
        ];
    }
}

<?php

use App\Models\Game;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('POST /api/games/{id}/submit', function () {
    beforeEach(function () {
        $this->player = User::factory()->create();
    });

    it('allows anonymous submit with scoring only (no progress persisted)', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 40]);

        $this->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
        ])
            ->assertOk()
            ->assertJsonPath('data.points_awarded', 0)
            ->assertJsonPath('data.is_first_completion', false);
    });

    it('returns correct score for valid answers', function () {
        $game = Game::factory()->create();
        $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 2, 'points' => 50]);
        $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 30]);

        $this->actingAs($this->player)->postJson("/api/games/{$game->id}/submit", [
            'answers' => [
                ['question_id' => $q1->id, 'selected_index' => 2], // correct
                ['question_id' => $q2->id, 'selected_index' => 1], // wrong
            ],
        ])
            ->assertOk()
            ->assertJsonPath('data.score', 1)
            ->assertJsonPath('data.total_questions', 2)
            ->assertJsonPath('data.points_earned', 50);
    });

    it('returns correct_answers only in the submit response', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 1, 'points' => 40]);

        $response = $this->actingAs($this->player)->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q->id, 'selected_index' => 1]],
        ])->assertOk();

        expect($response->json('data.correct_answers'))->toBeArray()->not->toBeEmpty();
        expect($response->json('data.correct_answers.0.correct_index'))->toBe(1);
    });

    it('rejects unknown question IDs with 422 (FR-009)', function () {
        $game = Game::factory()->create();
        Question::factory()->create(['game_id' => $game->id]);

        $this->actingAs($this->player)->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => 99999, 'selected_index' => 0]],
        ])->assertUnprocessable();
    });

    it('treats null selected_index as incorrect (FR-009a)', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 60]);

        $this->actingAs($this->player)->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q->id, 'selected_index' => null]],
        ])
            ->assertOk()
            ->assertJsonPath('data.score', 0)
            ->assertJsonPath('data.points_earned', 0);
    });

    it('treats omitted question as incorrect (FR-009a)', function () {
        $game = Game::factory()->create();
        $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 40]);
        $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 1, 'points' => 40]);

        // Only answer q1; q2 is omitted
        $this->actingAs($this->player)->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q1->id, 'selected_index' => 0]],
        ])
            ->assertOk()
            ->assertJsonPath('data.score', 1)
            ->assertJsonPath('data.total_questions', 2);
    });

    it('GET /api/games/{id} never exposes correct_index', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 2]);

        $response = $this->getJson("/api/games/{$game->id}")->assertOk();

        foreach ($response->json('data.questions') as $question) {
            expect($question)->not->toHaveKey('correct_index');
        }
    });
});

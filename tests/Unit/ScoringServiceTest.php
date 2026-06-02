<?php

use App\Models\Game;
use App\Models\Question;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new ScoringService;
});

it('scores all correct answers', function () {
    $game = Game::factory()->create();
    $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 50]);
    $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 1, 'points' => 30]);

    $result = $this->service->score($game, [
        ['question_id' => $q1->id, 'selected_index' => 0],
        ['question_id' => $q2->id, 'selected_index' => 1],
    ]);

    expect($result['score'])->toBe(2)
        ->and($result['total_questions'])->toBe(2)
        ->and($result['points_earned'])->toBe(80)
        ->and($result['correct_answers'])->toHaveCount(2);
});

it('scores partial correct answers', function () {
    $game = Game::factory()->create();
    $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 2, 'points' => 60]);
    $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 1, 'points' => 40]);

    $result = $this->service->score($game, [
        ['question_id' => $q1->id, 'selected_index' => 2],  // correct
        ['question_id' => $q2->id, 'selected_index' => 0],  // wrong
    ]);

    expect($result['score'])->toBe(1)
        ->and($result['points_earned'])->toBe(60);
});

it('scores all unanswered (null) as zero', function () {
    $game = Game::factory()->create();
    $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 50]);
    $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 2, 'points' => 50]);

    $result = $this->service->score($game, [
        ['question_id' => $q1->id, 'selected_index' => null],
        ['question_id' => $q2->id, 'selected_index' => null],
    ]);

    expect($result['score'])->toBe(0)
        ->and($result['points_earned'])->toBe(0)
        ->and($result['correct_answers'])->toBeEmpty();
});

it('scores timed-out (omitted) questions as zero', function () {
    $game = Game::factory()->create();
    $q1 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 50]);
    $q2 = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 1, 'points' => 50]);

    // Submit only q1; q2 is omitted (simulates timer expiry)
    $result = $this->service->score($game, [
        ['question_id' => $q1->id, 'selected_index' => 0],
    ]);

    expect($result['score'])->toBe(1)
        ->and($result['total_questions'])->toBe(2)
        ->and($result['points_earned'])->toBe(50);
});

it('returns correct correct_answers list', function () {
    $game = Game::factory()->create();
    $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 3, 'points' => 70]);

    $result = $this->service->score($game, [
        ['question_id' => $q->id, 'selected_index' => 3],
    ]);

    expect($result['correct_answers'])->toHaveCount(1)
        ->and($result['correct_answers'][0]['question_id'])->toBe($q->id)
        ->and($result['correct_answers'][0]['correct_index'])->toBe(3);
});

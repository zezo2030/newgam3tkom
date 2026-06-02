<?php

use App\Models\Game;
use App\Models\Question;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('authenticated game submission persists progress', function () {
    it('creates a UserProgress row and increases total_points on first completion', function () {
        $user = User::factory()->create(['total_points' => 0, 'password' => 'password123']);
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 100]);

        $response = $this->actingAs($user)
            ->postJson("/api/games/{$game->id}/submit", [
                'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
            ])
            ->assertOk();

        expect($response->json('data.points_awarded'))->toBe(100);
        expect($response->json('data.is_first_completion'))->toBeTrue();

        $this->assertDatabaseHas('user_progress', [
            'user_id' => $user->id,
            'game_id' => $game->id,
            'is_first_completion' => true,
            'points_awarded' => 100,
        ]);

        expect($user->fresh()->total_points)->toBe(100);
    });

    it('awards 0 points on a replay (Clarification Q1)', function () {
        $user = User::factory()->create(['total_points' => 100, 'password' => 'password123']);
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 100]);

        // Seed an existing first-completion row.
        UserProgress::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'is_first_completion' => true,
            'points_awarded' => 100,
        ]);

        $response = $this->actingAs($user)
            ->postJson("/api/games/{$game->id}/submit", [
                'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
            ])
            ->assertOk();

        expect($response->json('data.points_awarded'))->toBe(0);
        expect($response->json('data.is_first_completion'))->toBeFalse();

        // total_points unchanged.
        expect($user->fresh()->total_points)->toBe(100);
    });

    it('does not persist progress for anonymous users', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 50]);

        $this->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
        ])->assertOk()->assertJsonPath('data.points_awarded', 0);

        expect(UserProgress::count())->toBe(0);
    });
});

describe('GET /api/me/progress', function () {
    it('returns the users completed games', function () {
        $user = User::factory()->create(['total_points' => 50, 'current_streak' => 3, 'password' => 'password123']);
        $game = Game::factory()->create(['title' => 'لعبة الاختبار']);
        UserProgress::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'points_awarded' => 50,
        ]);

        $response = $this->actingAs($user)
            ->getJson('/api/me/progress')
            ->assertOk();

        expect($response->json('data.total_points'))->toBe(50);
        expect($response->json('data.current_streak'))->toBe(3);
        expect($response->json('data.completed'))->toHaveCount(1);
        expect($response->json('data.completed.0.game_title'))->toBe('لعبة الاختبار');
    });
});

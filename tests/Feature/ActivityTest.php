<?php

use App\Models\Activity;
use App\Models\Game;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GET /api/activity/live', function () {
    it('returns activities newest-first', function () {
        $user = User::factory()->create();

        $older = Activity::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subMinutes(5),
        ]);
        $newer = Activity::factory()->create([
            'user_id' => $user->id,
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/activity/live')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'type', 'user', 'ref_label', 'created_at']]]);

        $data = $response->json('data');
        expect($data[0]['id'])->toBe($newer->id);
        expect($data[1]['id'])->toBe($older->id);
    });

    it('returns an empty array when no activities exist', function () {
        $this->getJson('/api/activity/live')
            ->assertOk()
            ->assertJson(['data' => []]);
    });

    it('respects the ?limit query param', function () {
        $user = User::factory()->create();
        Activity::factory()->count(10)->create(['user_id' => $user->id]);

        $response = $this->getJson('/api/activity/live?limit=3')->assertOk();
        expect($response->json('data'))->toHaveCount(3);
    });

    it('includes user name and avatar in each entry', function () {
        $user = User::factory()->create(['name' => 'أحمد', 'avatar' => null]);
        Activity::factory()->create(['user_id' => $user->id]);

        $data = $this->getJson('/api/activity/live')->assertOk()->json('data.0');
        expect($data['user']['name'])->toBe('أحمد');
        expect($data['user']['id'])->toBe($user->id);
    });
});

describe('game completion records an activity', function () {
    it('creates an activity row when an authenticated user submits a game', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create(['title' => 'اختبار التاريخ']);
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 10]);

        $this->actingAs($user)
            ->postJson("/api/games/{$game->id}/submit", [
                'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
            ])
            ->assertOk();

        $this->assertDatabaseHas('activities', [
            'user_id' => $user->id,
            'type' => 'game_completed',
            'ref_id' => $game->id,
            'ref_label' => 'اختبار التاريخ',
        ]);
    });

    it('accepts anonymous submit for scoring but does not create an activity', function () {
        $game = Game::factory()->create();
        $q = Question::factory()->create(['game_id' => $game->id, 'correct_index' => 0, 'points' => 10]);

        $this->postJson("/api/games/{$game->id}/submit", [
            'answers' => [['question_id' => $q->id, 'selected_index' => 0]],
        ])->assertOk();

        expect(Activity::count())->toBe(0);
    });
});

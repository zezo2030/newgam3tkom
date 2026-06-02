<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GET /api/leaderboard', function () {
    it('returns users ordered by total_points descending', function () {
        $first = User::factory()->create(['total_points' => 500]);
        $second = User::factory()->create(['total_points' => 300]);
        $third = User::factory()->create(['total_points' => 100]);

        $response = $this->getJson('/api/leaderboard')
            ->assertOk()
            ->assertJsonStructure(['data' => [['rank', 'user_id', 'name', 'avatar', 'total_points']]]);

        $data = $response->json('data');
        expect($data[0]['user_id'])->toBe($first->id);
        expect($data[0]['rank'])->toBe(1);
        expect($data[1]['user_id'])->toBe($second->id);
        expect($data[1]['rank'])->toBe(2);
        expect($data[2]['user_id'])->toBe($third->id);
        expect($data[2]['rank'])->toBe(3);
    });

    it('returns an empty array when no users exist', function () {
        $this->getJson('/api/leaderboard')
            ->assertOk()
            ->assertJson(['data' => []]);
    });

    it('excludes disabled users', function () {
        User::factory()->create(['total_points' => 200]);
        User::factory()->disabled()->create(['total_points' => 9999]);

        $response = $this->getJson('/api/leaderboard')->assertOk();
        $points = collect($response->json('data'))->pluck('total_points');
        expect($points->toArray())->not->toContain(9999);
    });

    it('respects the ?limit query param', function () {
        User::factory()->count(5)->create(['total_points' => 100]);

        $response = $this->getJson('/api/leaderboard?limit=3')->assertOk();
        expect($response->json('data'))->toHaveCount(3);
    });

    it('caps limit at 200', function () {
        User::factory()->count(5)->create(['total_points' => 50]);

        $response = $this->getJson('/api/leaderboard?limit=9999')->assertOk();
        expect(count($response->json('data')))->toBeLessThanOrEqual(200);
    });
});

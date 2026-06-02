<?php

use App\Models\Game;
use App\Models\GameRoom;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.key' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=']);
});

it('requires login before creating a live room', function () {
    $game = Game::factory()->create();
    Question::factory()->create(['game_id' => $game->id]);

    $this->post(route('live-rooms.store', $game->id))
        ->assertRedirect(route('login'));
});

it('creates a live room for an authenticated player', function () {
    $user = User::factory()->create();
    $game = Game::factory()->create();
    Question::factory()->create(['game_id' => $game->id]);

    $this->actingAs($user)
        ->post(route('live-rooms.store', $game->id))
        ->assertRedirect();

    $room = GameRoom::first();

    expect($room)->not->toBeNull()
        ->and($room->participants()->where('user_id', $user->id)->exists())->toBeTrue();
});

it('keeps all players on the same question until everyone answers', function () {
    $firstUser = User::factory()->create(['name' => 'First']);
    $secondUser = User::factory()->create(['name' => 'Second']);
    $game = Game::factory()->create();
    $firstQuestion = Question::factory()->create([
        'game_id' => $game->id,
        'correct_index' => 0,
        'points' => 10,
        'sort_order' => 0,
    ]);
    Question::factory()->create([
        'game_id' => $game->id,
        'correct_index' => 1,
        'points' => 10,
        'sort_order' => 1,
    ]);

    $this->actingAs($firstUser)->post(route('live-rooms.store', $game->id));
    $room = GameRoom::first();

    $this->actingAs($secondUser)->get(route('live-rooms.show', $room->code))->assertOk();
    $this->actingAs($firstUser)->post(route('live-rooms.start', $room->code))->assertOk();

    $this->actingAs($firstUser)
        ->post(route('live-rooms.answer', $room->code), [
            'question_id' => $firstQuestion->id,
            'selected_index' => 0,
        ])
        ->assertOk()
        ->assertJsonPath('data.current_question_index', 0);

    $this->actingAs($secondUser)
        ->post(route('live-rooms.answer', $room->code), [
            'question_id' => $firstQuestion->id,
            'selected_index' => 1,
        ])
        ->assertOk()
        ->assertJsonPath('data.current_question_index', 1);
});

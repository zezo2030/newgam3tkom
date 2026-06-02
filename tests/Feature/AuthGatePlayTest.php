<?php

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.key' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=']);
});

it('redirects guests to login when opening a category section', function () {
    $category = Category::factory()->create();

    $this->get(route('category.show', [$category->path->slug, $category->id]))
        ->assertRedirect(route('login'));
});

it('redirects guests to login when opening a path section', function () {
    $category = Category::factory()->create();

    $this->get(route('path.show', $category->path->slug))
        ->assertRedirect(route('login'));
});

it('redirects guests to login when opening a game', function () {
    $game = Game::factory()->create();
    Question::factory()->create(['game_id' => $game->id]);

    $this->get(route('game.show', $game->id))
        ->assertRedirect(route('login'));
});

it('redirects guests to login when opening challenges path, category, or game', function () {
    $path = Path::factory()->create([
        'slug' => 'challenges',
        'label' => 'التحديات',
    ]);
    $category = Category::factory()->create([
        'path_id' => $path->id,
        'name' => 'التحديات التفاعلية',
    ]);
    $game = Game::factory()->create(['category_id' => $category->id]);
    Question::factory()->create(['game_id' => $game->id]);

    $this->get(route('path.show', 'challenges'))
        ->assertRedirect(route('login'));

    $this->get(route('category.show', ['challenges', $category->id]))
        ->assertRedirect(route('login'));

    $this->get(route('game.show', $game->id))
        ->assertRedirect(route('login'));
});

it('lets logged-in players open category sections and games', function () {
    $user = User::factory()->create();
    $game = Game::factory()->create();
    Question::factory()->create(['game_id' => $game->id]);
    $category = $game->category;

    $this->actingAs($user)
        ->get(route('path.show', $category->path->slug))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('category.show', [$category->path->slug, $category->id]))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('game.show', $game->id))
        ->assertOk();
});

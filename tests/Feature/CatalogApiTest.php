<?php

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GET /api/routes', function () {
    it('returns all paths', function () {
        Path::factory()->count(3)->create();

        $this->getJson('/api/routes')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'slug', 'label', 'emoji', 'brand_colors']]])
            ->assertJsonCount(3, 'data');
    });

    it('returns empty collection when no paths', function () {
        $this->getJson('/api/routes')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    });
});

describe('GET /api/routes/{slug}', function () {
    it('returns a path by slug', function () {
        $path = Path::factory()->create(['slug' => 'test-path']);

        $this->getJson('/api/routes/test-path')
            ->assertOk()
            ->assertJsonPath('data.slug', 'test-path');
    });

    it('returns 404 for unknown slug', function () {
        $this->getJson('/api/routes/does-not-exist')
            ->assertNotFound();
    });
});

describe('GET /api/routes/{slug}/categories', function () {
    it('returns categories for a path', function () {
        $path = Path::factory()->create(['slug' => 'my-path']);
        Category::factory()->count(4)->create(['path_id' => $path->id]);

        $this->getJson('/api/routes/my-path/categories')
            ->assertOk()
            ->assertJsonCount(4, 'data');
    });

    it('returns 404 for unknown path slug', function () {
        $this->getJson('/api/routes/ghost/categories')
            ->assertNotFound();
    });
});

describe('GET /api/categories/{id}/games', function () {
    it('returns published games for a category', function () {
        $category = Category::factory()->create();
        Game::factory()->count(3)->create(['category_id' => $category->id, 'is_published' => true]);
        Game::factory()->create(['category_id' => $category->id, 'is_published' => false]);

        $this->getJson("/api/categories/{$category->id}/games")
            ->assertOk()
            ->assertJsonCount(3, 'data');
    });

    it('returns 404 for unknown category', function () {
        $this->getJson('/api/categories/9999/games')
            ->assertNotFound();
    });
});

describe('GET /api/games/{id}', function () {
    it('returns game with questions and no correct_index', function () {
        $game = Game::factory()->create();
        Question::factory()->count(5)->create(['game_id' => $game->id]);

        $response = $this->getJson("/api/games/{$game->id}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'title', 'questions']]);

        // FR-007: correct_index must never appear in a GET response
        $questions = $response->json('data.questions');
        foreach ($questions as $q) {
            expect($q)->not->toHaveKey('correct_index');
        }
    });

    it('returns is_playable false when game has no questions', function () {
        $game = Game::factory()->create(['is_published' => true]);

        $this->getJson("/api/games/{$game->id}")
            ->assertOk()
            ->assertJsonPath('data.is_playable', false)
            ->assertJsonCount(0, 'data.questions');
    });

    it('returns 404 for unknown game', function () {
        $this->getJson('/api/games/9999')
            ->assertNotFound();
    });
});

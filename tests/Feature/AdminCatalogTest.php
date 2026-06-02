<?php

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ─── Role enforcement (FR-020, FR-030) ───────────────────────────────────────

describe('admin route enforcement', function () {
    it('returns 403 for a player on GET /api/admin/routes', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)->getJson('/api/admin/routes')->assertForbidden();
    });

    it('returns 401 for unauthenticated requests on GET /api/admin/routes', function () {
        $this->getJson('/api/admin/routes')->assertUnauthorized();
    });

    it('returns 403 for a player on POST /api/admin/routes', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)
            ->postJson('/api/admin/routes', ['slug' => 'x', 'label' => 'X'])
            ->assertForbidden();
    });

    it('returns 403 for a player on /api/admin/categories', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)->getJson('/api/admin/categories')->assertForbidden();
    });

    it('returns 403 for a player on /api/admin/games', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)->getJson('/api/admin/games')->assertForbidden();
    });

    it('returns 403 for a player on /api/admin/questions', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)->getJson('/api/admin/questions')->assertForbidden();
    });
});

// ─── Path (Route) CRUD ───────────────────────────────────────────────────────

describe('admin path CRUD', function () {
    it('admin can list paths', function () {
        $admin = User::factory()->admin()->create();
        Path::factory()->count(3)->create();

        $this->actingAs($admin)
            ->getJson('/api/admin/routes')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'slug', 'label']]]);
    });

    it('admin can create a path', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/routes', [
                'slug' => 'new-path',
                'label' => 'مسار جديد',
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'new-path');

        $this->assertDatabaseHas('paths', ['slug' => 'new-path']);
    });

    it('admin can update a path', function () {
        $admin = User::factory()->admin()->create();
        $path = Path::factory()->create(['label' => 'قديم']);

        $this->actingAs($admin)
            ->putJson("/api/admin/routes/{$path->id}", ['label' => 'جديد'])
            ->assertOk()
            ->assertJsonPath('data.label', 'جديد');
    });

    it('admin can delete a path and gets dependent counts', function () {
        $admin = User::factory()->admin()->create();
        $path = Path::factory()->create();
        $category = Category::factory()->create(['path_id' => $path->id]);

        $this->actingAs($admin)
            ->deleteJson("/api/admin/routes/{$path->id}")
            ->assertOk()
            ->assertJsonPath('data.deleted_id', $path->id)
            ->assertJsonStructure(['data' => ['deleted_id', 'dependents']]);

        $this->assertDatabaseMissing('paths', ['id' => $path->id]);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    });

    it('rejects duplicate slug on create', function () {
        $admin = User::factory()->admin()->create();
        Path::factory()->create(['slug' => 'taken']);

        $this->actingAs($admin)
            ->postJson('/api/admin/routes', ['slug' => 'taken', 'label' => 'X'])
            ->assertUnprocessable();
    });
});

// ─── Category CRUD ────────────────────────────────────────────────────────────

describe('admin category CRUD', function () {
    it('admin can create a category', function () {
        $admin = User::factory()->admin()->create();
        $path = Path::factory()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/categories', [
                'path_id' => $path->id,
                'name' => 'تصنيف جديد',
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'تصنيف جديد');
    });

    it('admin can delete a category and gets game count in response', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        Game::factory()->count(2)->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->deleteJson("/api/admin/categories/{$category->id}")
            ->assertOk()
            ->assertJsonPath('data.dependents.games_count', 2);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    });
});

// ─── Game CRUD ────────────────────────────────────────────────────────────────

describe('admin game CRUD', function () {
    it('admin can create a game', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/games', [
                'category_id' => $category->id,
                'title' => 'لعبة الاختبار',
                'type' => 'quiz',
                'points' => 100,
            ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'لعبة الاختبار');
    });

    it('rejects invalid type enum', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/games', [
                'category_id' => $category->id,
                'title' => 'X',
                'type' => 'invalid_type',
            ])
            ->assertUnprocessable();
    });

    it('admin can update game publish status', function () {
        $admin = User::factory()->admin()->create();
        $game = Game::factory()->create(['is_published' => true]);

        $this->actingAs($admin)
            ->putJson("/api/admin/games/{$game->id}", ['is_published' => false])
            ->assertOk()
            ->assertJsonPath('data.is_published', false);
    });
});

// ─── Question CRUD ────────────────────────────────────────────────────────────

describe('admin question CRUD', function () {
    it('admin can create a question with correct_index exposed', function () {
        $admin = User::factory()->admin()->create();
        $game = Game::factory()->create();

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/questions', [
                'game_id' => $game->id,
                'text' => 'ما هو لون السماء؟',
                'options' => ['أخضر', 'أزرق', 'أحمر'],
                'correct_index' => 1,
                'points' => 10,
            ])
            ->assertCreated();

        expect($response->json('data.correct_index'))->toBe(1);
        $this->assertDatabaseHas('questions', ['game_id' => $game->id, 'correct_index' => 1]);
    });

    it('rejects correct_index out of range', function () {
        $admin = User::factory()->admin()->create();
        $game = Game::factory()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/questions', [
                'game_id' => $game->id,
                'text' => 'سؤال',
                'options' => ['أ', 'ب'],
                'correct_index' => 5,
                'points' => 10,
            ])
            ->assertStatus(422);
    });

    it('admin can delete a question', function () {
        $admin = User::factory()->admin()->create();
        $question = Question::factory()->create();

        $this->actingAs($admin)
            ->deleteJson("/api/admin/questions/{$question->id}")
            ->assertOk()
            ->assertJsonPath('data.deleted_id', $question->id);

        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    });
});

// ─── Stats ───────────────────────────────────────────────────────────────────

describe('GET /api/admin/stats', function () {
    it('returns platform stats for admins', function () {
        $admin = User::factory()->admin()->create();
        User::factory()->count(4)->create();

        $this->actingAs($admin)
            ->getJson('/api/admin/stats')
            ->assertOk()
            ->assertJsonStructure(['data' => ['total_users', 'games_played_today', 'points_awarded_today']])
            ->assertJsonPath('data.total_users', 5);
    });

    it('returns 403 for a player', function () {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)->getJson('/api/admin/stats')->assertForbidden();
    });
});

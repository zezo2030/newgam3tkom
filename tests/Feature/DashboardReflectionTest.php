<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Verify that catalog content created/modified via the admin API is immediately
 * visible and playable on the public site (FR-028).
 */
describe('dashboard-created content reflects on public API', function () {
    it('a game created by admin appears in the public category games list', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        // Admin creates the game via the API.
        $createResponse = $this->actingAs($admin)
            ->postJson('/api/admin/games', [
                'category_id' => $category->id,
                'title' => 'لعبة المعرفة',
                'type' => 'quiz',
                'points' => 50,
                'is_published' => true,
            ])
            ->assertCreated();

        $gameId = $createResponse->json('data.id');

        // Public site lists it without auth.
        $this->getJson("/api/categories/{$category->id}/games")
            ->assertOk()
            ->assertJsonFragment(['id' => $gameId, 'title' => 'لعبة المعرفة']);
    });

    it('a game with questions created by admin is playable on the public API', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        // Create game.
        $gameId = $this->actingAs($admin)
            ->postJson('/api/admin/games', [
                'category_id' => $category->id,
                'title' => 'لعبة قابلة للتشغيل',
                'type' => 'quiz',
                'points' => 100,
                'is_published' => true,
            ])
            ->assertCreated()
            ->json('data.id');

        // Create question.
        $this->actingAs($admin)
            ->postJson('/api/admin/questions', [
                'game_id' => $gameId,
                'text' => 'ما هو عاصمة السعودية؟',
                'options' => ['دبي', 'الرياض', 'القاهرة'],
                'correct_index' => 1,
                'points' => 100,
            ])
            ->assertCreated();

        // Public GET game — questions present, no correct_index exposed.
        $gameResponse = $this->getJson("/api/games/{$gameId}")
            ->assertOk()
            ->assertJsonPath('data.is_playable', true);

        $question = $gameResponse->json('data.questions.0');
        expect($question)->toHaveKey('text');
        expect($question)->not->toHaveKey('correct_index');

        // Anonymous user can submit and receives a scored response.
        $questionId = $question['id'];

        $this->postJson("/api/games/{$gameId}/submit", [
            'answers' => [['question_id' => $questionId, 'selected_index' => 1]],
        ])
            ->assertOk()
            ->assertJsonPath('data.score', 1)
            ->assertJsonPath('data.points_earned', 100);
    });

    it('a path created by admin appears on the public routes list', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/routes', [
                'slug' => 'new-admin-path',
                'label' => 'مسار إداري',
            ])
            ->assertCreated();

        $this->getJson('/api/routes')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'new-admin-path']);
    });

    it('unpublishing a game hides it from the public catalog', function () {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $gameId = $this->actingAs($admin)
            ->postJson('/api/admin/games', [
                'category_id' => $category->id,
                'title' => 'لعبة مؤقتة',
                'type' => 'quiz',
                'points' => 20,
                'is_published' => true,
            ])
            ->assertCreated()
            ->json('data.id');

        // Visible while published.
        $this->getJson("/api/categories/{$category->id}/games")
            ->assertOk()
            ->assertJsonFragment(['id' => $gameId]);

        // Admin unpublishes it.
        $this->actingAs($admin)
            ->putJson("/api/admin/games/{$gameId}", ['is_published' => false])
            ->assertOk();

        // No longer visible on public endpoint.
        $this->getJson("/api/categories/{$category->id}/games")
            ->assertOk()
            ->assertJsonMissing(['id' => $gameId]);
    });
});

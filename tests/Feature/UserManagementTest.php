<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GET /api/admin/users', function () {
    it('returns paginated user list for admin', function () {
        $admin = User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $this->actingAs($admin)
            ->getJson('/api/admin/users')
            ->assertOk()
            ->assertJsonStructure(['data', 'total']);
    });

    it('searches users by name', function () {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['name' => 'أحمد الشمري']);
        User::factory()->create(['name' => 'سارة الغامدي']);

        $response = $this->actingAs($admin)
            ->getJson('/api/admin/users?q=أحمد')
            ->assertOk();

        $data = $response->json('data');
        expect(collect($data)->pluck('name'))->toContain('أحمد الشمري');
        expect(collect($data)->pluck('name'))->not->toContain('سارة الغامدي');
    });

    it('searches users by email', function () {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'target@example.com']);
        User::factory()->create(['email' => 'other@example.com']);

        $response = $this->actingAs($admin)
            ->getJson('/api/admin/users?q=target')
            ->assertOk();

        $data = $response->json('data');
        expect(collect($data)->pluck('email'))->toContain('target@example.com');
    });

    it('returns 403 for non-admin (FR-030)', function () {
        $player = User::factory()->create();

        $this->actingAs($player)
            ->getJson('/api/admin/users')
            ->assertForbidden();
    });

    it('returns 401 when unauthenticated', function () {
        $this->getJson('/api/admin/users')->assertUnauthorized();
    });
});

describe('PUT /api/admin/users/{id}', function () {
    it('changes a user role to admin', function () {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($admin)
            ->putJson("/api/admin/users/{$player->id}", ['role' => 'admin'])
            ->assertOk()
            ->assertJsonPath('data.role', 'admin');

        $this->assertDatabaseHas('users', ['id' => $player->id, 'role' => 'admin']);
    });

    it('disables a user account', function () {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create(['is_enabled' => true]);

        $this->actingAs($admin)
            ->putJson("/api/admin/users/{$player->id}", ['is_enabled' => false])
            ->assertOk()
            ->assertJsonPath('data.is_enabled', false);

        $this->assertDatabaseHas('users', ['id' => $player->id, 'is_enabled' => false]);
    });

    it('re-enables a disabled user', function () {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->disabled()->create();

        $this->actingAs($admin)
            ->putJson("/api/admin/users/{$player->id}", ['is_enabled' => true])
            ->assertOk()
            ->assertJsonPath('data.is_enabled', true);
    });

    it('rejects invalid role values with 422', function () {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create();

        $this->actingAs($admin)
            ->putJson("/api/admin/users/{$player->id}", ['role' => 'superadmin'])
            ->assertUnprocessable();
    });

    it('returns 404 for unknown user', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->putJson('/api/admin/users/999999', ['role' => 'player'])
            ->assertNotFound();
    });

    it('returns 403 for non-admin (FR-030)', function () {
        $player = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($player)
            ->putJson("/api/admin/users/{$other->id}", ['role' => 'admin'])
            ->assertForbidden();
    });
});

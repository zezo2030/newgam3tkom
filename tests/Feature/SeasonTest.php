<?php

use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GET /api/admin/seasons', function () {
    it('returns all seasons for admin', function () {
        $admin = User::factory()->admin()->create();
        Season::factory()->count(3)->create();

        $this->actingAs($admin)
            ->getJson('/api/admin/seasons')
            ->assertOk()
            ->assertJsonStructure(['data'])
            ->assertJsonCount(3, 'data');
    });

    it('returns 403 for non-admin', function () {
        $player = User::factory()->create();

        $this->actingAs($player)
            ->getJson('/api/admin/seasons')
            ->assertForbidden();
    });
});

describe('POST /api/admin/seasons', function () {
    it('creates a season with valid data', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/seasons', [
                'name' => 'موسم الربيع 2026',
                'starts_at' => '2026-06-01',
                'ends_at' => '2026-08-31',
                'status' => 'upcoming',
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'موسم الربيع 2026');

        $this->assertDatabaseHas('seasons', ['name' => 'موسم الربيع 2026']);
    });

    it('rejects ends_at before starts_at (data model validation)', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/seasons', [
                'name' => 'موسم خاطئ',
                'starts_at' => '2026-08-01',
                'ends_at' => '2026-07-01',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['ends_at']);
    });

    it('rejects missing required fields with 422', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/seasons', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'starts_at', 'ends_at']);
    });

    it('rejects invalid status value', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson('/api/admin/seasons', [
                'name' => 'موسم',
                'starts_at' => '2026-06-01',
                'ends_at' => '2026-08-31',
                'status' => 'unknown',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    });
});

describe('GET /api/admin/seasons/{id}', function () {
    it('returns a single season', function () {
        $admin = User::factory()->admin()->create();
        $season = Season::factory()->create(['name' => 'موسم الشتاء']);

        $this->actingAs($admin)
            ->getJson("/api/admin/seasons/{$season->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'موسم الشتاء');
    });

    it('returns 404 for unknown season', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson('/api/admin/seasons/999999')
            ->assertNotFound();
    });
});

describe('PUT /api/admin/seasons/{id}', function () {
    it('updates a season', function () {
        $admin = User::factory()->admin()->create();
        $season = Season::factory()->create([
            'status' => 'upcoming',
        ]);

        $this->actingAs($admin)
            ->putJson("/api/admin/seasons/{$season->id}", [
                'name' => $season->name,
                'starts_at' => $season->starts_at->toDateString(),
                'ends_at' => $season->ends_at->toDateString(),
                'status' => 'active',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'active');
    });

    it('rejects ends_at before starts_at on update', function () {
        $admin = User::factory()->admin()->create();
        $season = Season::factory()->create([
            'starts_at' => '2026-06-01',
            'ends_at' => '2026-08-31',
        ]);

        $this->actingAs($admin)
            ->putJson("/api/admin/seasons/{$season->id}", [
                'name' => $season->name,
                'starts_at' => '2026-08-01',
                'ends_at' => '2026-07-01',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['ends_at']);
    });
});

describe('DELETE /api/admin/seasons/{id}', function () {
    it('deletes a season and returns 204', function () {
        $admin = User::factory()->admin()->create();
        $season = Season::factory()->create();

        $this->actingAs($admin)
            ->deleteJson("/api/admin/seasons/{$season->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('seasons', ['id' => $season->id]);
    });

    it('returns 404 for unknown season', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->deleteJson('/api/admin/seasons/999999')
            ->assertNotFound();
    });
});

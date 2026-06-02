<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Disabled account — API login (FR-026)', function () {
    it('returns 403 when a disabled user attempts API login', function () {
        User::factory()->disabled()->create([
            'email' => 'disabled@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'disabled@example.com',
            'password' => 'password123',
        ])->assertForbidden();
    });

    it('allows login after account is re-enabled', function () {
        $user = User::factory()->disabled()->create([
            'email' => 'willbeback@example.com',
            'password' => 'password123',
        ]);

        // Disabled → 403
        $this->postJson('/api/auth/login', [
            'email' => 'willbeback@example.com',
            'password' => 'password123',
        ])->assertForbidden();

        // Admin re-enables the account
        $user->update(['is_enabled' => true]);

        // Now login succeeds
        $this->postJson('/api/auth/login', [
            'email' => 'willbeback@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['data' => ['token']]);
    });
});

describe('Disabled account — web login (FR-026)', function () {
    it('rejects session login for a disabled account', function () {
        User::factory()->disabled()->create([
            'email' => 'webdisabled@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'webdisabled@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
    });
});

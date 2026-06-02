<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('POST /api/auth/signup', function () {
    it('creates a user and returns a token', function () {
        $this->postJson('/api/auth/signup', [
            'name' => 'محمد',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertCreated()
            ->assertJsonStructure(['data' => ['user', 'token']])
            ->assertJsonPath('data.user.email', 'test@example.com');

        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'player']);
    });

    it('rejects duplicate email with 422', function () {
        User::factory()->create(['email' => 'dup@example.com']);

        $this->postJson('/api/auth/signup', [
            'name' => 'سارة',
            'email' => 'dup@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertUnprocessable();
    });

    it('rejects password shorter than 8 chars', function () {
        $this->postJson('/api/auth/signup', [
            'name' => 'عمر',
            'email' => 'omar@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertUnprocessable();
    });
});

describe('POST /api/auth/login', function () {
    it('returns a token for valid credentials', function () {
        User::factory()->create(['email' => 'player@example.com', 'password' => 'password123']);

        $this->postJson('/api/auth/login', [
            'email' => 'player@example.com',
            'password' => 'password123',
        ])
            ->assertOk()
            ->assertJsonStructure(['data' => ['user', 'token']]);
    });

    it('returns 401 for wrong password', function () {
        User::factory()->create(['email' => 'player@example.com', 'password' => 'password123']);

        $this->postJson('/api/auth/login', [
            'email' => 'player@example.com',
            'password' => 'wrongpassword',
        ])->assertUnauthorized();
    });

    it('returns 401 for unknown email', function () {
        $this->postJson('/api/auth/login', [
            'email' => 'nobody@example.com',
            'password' => 'password123',
        ])->assertUnauthorized();
    });

    it('returns 403 for a disabled account (FR-026)', function () {
        User::factory()->disabled()->create([
            'email' => 'banned@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'banned@example.com',
            'password' => 'password123',
        ])->assertForbidden();
    });
});

describe('POST /api/auth/logout', function () {
    it('revokes the token and returns 204', function () {
        $user = User::factory()->create(['password' => 'password123']);
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // The token is gone — subsequent requests with it are rejected.
        $this->flushSession();
        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    });

    it('requires authentication', function () {
        $this->postJson('/api/auth/logout')->assertUnauthorized();
    });
});

describe('GET /api/me', function () {
    it('returns the authenticated user', function () {
        $user = User::factory()->create(['password' => 'password123']);

        $this->actingAs($user)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonMissingPath('data.password');
    });

    it('requires authentication', function () {
        $this->getJson('/api/me')->assertUnauthorized();
    });
});

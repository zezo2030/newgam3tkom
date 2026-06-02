<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Profile Page', function () {
    it('redirects guest user to login page', function () {
        $this->get('/profile')
            ->assertRedirect(route('login'));
    });

    it('renders the profile page for authenticated user', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email);
    });

    it('can update profile information', function () {
        $user = User::factory()->create([
            'name' => 'قديم',
            'email' => 'old@example.com',
        ]);

        $this->actingAs($user)
            ->post('/profile', [
                'name' => 'جديد',
                'email' => 'new@example.com',
                'avatar' => 'https://api.dicebear.com/7.x/adventurer/svg?seed=Jack',
            ])
            ->assertRedirect();

        $user->refresh();

        expect($user->name)->toBe('جديد');
        expect($user->email)->toBe('new@example.com');
        expect($user->avatar)->toBe('https://api.dicebear.com/7.x/adventurer/svg?seed=Jack');
    });

    it('validates profile update input', function () {
        $user = User::factory()->create([
            'name' => 'أحمد',
            'email' => 'ahmed@example.com',
        ]);

        // Email already taken
        $otherUser = User::factory()->create(['email' => 'other@example.com']);

        $this->actingAs($user)
            ->post('/profile', [
                'name' => '',
                'email' => 'other@example.com',
            ])
            ->assertSessionHasErrors(['name', 'email']);
    });
});

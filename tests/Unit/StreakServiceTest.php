<?php

use App\Models\User;
use App\Services\StreakService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new StreakService;
});

describe('StreakService::update', function () {
    it('sets streak to 1 on the first ever completion (null last_activity_date)', function () {
        $user = User::factory()->make([
            'current_streak' => 0,
            'last_activity_date' => null,
        ]);

        $this->service->update($user);

        expect($user->current_streak)->toBe(1);
        expect($user->last_activity_date->toDateString())->toBe(today()->toDateString());
    });

    it('increments the streak on consecutive days', function () {
        Carbon::setTestNow('2026-05-18');
        $user = User::factory()->make([
            'current_streak' => 5,
            'last_activity_date' => Carbon::yesterday(),
        ]);

        $this->service->update($user);

        expect($user->current_streak)->toBe(6);
        Carbon::setTestNow(null);
    });

    it('resets the streak when a day is missed', function () {
        Carbon::setTestNow('2026-05-18');
        $user = User::factory()->make([
            'current_streak' => 10,
            'last_activity_date' => Carbon::parse('2026-05-16'), // 2 days ago
        ]);

        $this->service->update($user);

        expect($user->current_streak)->toBe(1);
        Carbon::setTestNow(null);
    });

    it('does not change the streak when completing on the same day twice', function () {
        Carbon::setTestNow('2026-05-18');
        $user = User::factory()->make([
            'current_streak' => 7,
            'last_activity_date' => Carbon::today(),
        ]);

        $this->service->update($user);

        expect($user->current_streak)->toBe(7); // unchanged
        Carbon::setTestNow(null);
    });

    it('sets last_activity_date to today when incrementing', function () {
        Carbon::setTestNow('2026-05-18');
        $user = User::factory()->make([
            'current_streak' => 3,
            'last_activity_date' => Carbon::yesterday(),
        ]);

        $this->service->update($user);

        expect($user->last_activity_date->toDateString())->toBe('2026-05-18');
        Carbon::setTestNow(null);
    });
});

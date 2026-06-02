<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserProgress> */
class UserProgressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'score' => $this->faker->numberBetween(0, 10),
            'points_awarded' => $this->faker->numberBetween(0, 200),
            'is_first_completion' => true,
            'streak_count' => $this->faker->numberBetween(1, 30),
            'completed_at' => now(),
        ];
    }

    public function replay(): static
    {
        return $this->state(['is_first_completion' => false, 'points_awarded' => 0]);
    }
}

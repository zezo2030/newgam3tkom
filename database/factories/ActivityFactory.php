<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Activity> */
class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'game_completed',
            'ref_id' => $this->faker->numberBetween(1, 100),
            'ref_label' => $this->faker->sentence(3),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Season> */
class SeasonFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('+1 week', '+3 months');
        $end = $this->faker->dateTimeBetween($start, '+6 months');

        return [
            'name' => $this->faker->words(3, true).' season',
            'starts_at' => $start->format('Y-m-d'),
            'ends_at' => $end->format('Y-m-d'),
            'status' => $this->faker->randomElement(['upcoming', 'active', 'ended']),
        ];
    }

    public function upcoming(): static
    {
        return $this->state(['status' => 'upcoming']);
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function ended(): static
    {
        return $this->state(['status' => 'ended']);
    }
}

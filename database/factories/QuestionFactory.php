<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Question> */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        $options = [
            $this->faker->word(),
            $this->faker->word(),
            $this->faker->word(),
            $this->faker->word(),
        ];

        return [
            'game_id' => Game::factory(),
            'text' => $this->faker->sentence().'؟',
            'options' => $options,
            'correct_index' => $this->faker->numberBetween(0, count($options) - 1),
            'points' => $this->faker->numberBetween(10, 100),
            'time_limit' => $this->faker->randomElement([null, 30, 60]),
            'sort_order' => 0,
        ];
    }
}

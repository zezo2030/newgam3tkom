<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Path;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'path_id' => Path::factory(),
            'icon' => '📚',
            'name' => $this->faker->words(3, true),
            'color_from' => '#'.$this->faker->hexColor(),
            'color_to' => '#'.$this->faker->hexColor(),
            'badge' => $this->faker->word(),
            'players_label' => '👥 10 مشارك الآن',
            'sort_order' => 0,
        ];
    }
}

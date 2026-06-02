<?php

namespace Database\Factories;

use App\Models\Path;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Path> */
class PathFactory extends Factory
{
    public function definition(): array
    {
        $label = $this->faker->words(2, true);

        return [
            'slug' => Str::slug($label).'-'.$this->faker->unique()->numberBetween(1, 9999),
            'label' => $label,
            'emoji' => '🎯',
            'brand_color_a' => '#'.$this->faker->hexColor(),
            'brand_color_b' => '#'.$this->faker->hexColor(),
            'brand_color_c' => '#'.$this->faker->hexColor(),
            'title' => $this->faker->sentence(4),
            'intro' => $this->faker->sentence(10),
            'popular' => ['item 1', 'item 2'],
            'steps' => ['step 1', 'step 2'],
            'sort_order' => 0,
        ];
    }
}

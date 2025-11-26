<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);
        $published_at_string = fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s');

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'description' => fake()->paragraph(2),
            'file' => json_encode(['url' => fake()->url()]),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'category' => fake()->randomElement(['administrative', 'executive']),
            'published_at' => $published_at_string,
        ];
    }
}

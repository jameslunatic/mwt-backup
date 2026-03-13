<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DownloadFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'description' => fake()->paragraph(2),
            'file' => fake()->url(),
            'published_at' => fake()->dateTimeBetween('-4 year', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
        ];
    }
}

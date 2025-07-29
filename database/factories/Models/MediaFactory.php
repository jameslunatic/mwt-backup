<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'alt' => fake()->sentence(3),
            'type' => fake()->randomElement(['image', 'doc', 'pdf', 'other']),
            'file' => fake()->imageUrl(640, 480, 'media'),
            'uploaded_by' => 1,
            'uploaded_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

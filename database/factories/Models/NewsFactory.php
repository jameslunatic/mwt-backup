<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'excerpt' => fake()->paragraph(2),
            'body' => fake()->paragraphs(5, true),
            'image' => fake()->imageUrl(640, 480, 'news'),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'author_id' => 1,
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
        ];
    }
}

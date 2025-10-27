<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);
        return [
            'user_id' => \App\Models\User::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'excerpt' => fake()->paragraph(2),
            'body' => fake()->paragraphs(5, true),
            'image' => fake()->imageUrl(640, 480, 'event'),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            //'author_id' => 1,
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'description' => fake()->paragraph(2),
            'location' => fake()->city(),
            'start_date' => fake()->dateTimeBetween('-1 year', '+1 year'),
            'end_date' => fake()->dateTimeBetween('now', '+2 years'),
        ];
    }
}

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
            'user_id' => \App\Models\User::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'excerpt' => fake()->paragraph(2),
            'body' => fake()->paragraphs(5, true),
            'image' => fake()->randomElement([
                '/images/construction.jpg',
                '/images/medical.jpg',
                '/images/scholarship1.jpg',
                '/images/businesspermit.webp',
                '/images/buildingPermit.jpg',
                '/images/propertyTax.jpg',
                '/images/logo.png',
                '/images/mayor.jpg',
                '/images/MultiPurposeHall.webp',
                '/images/plaza.webp',
                '/images/publicMarket.jpg',
                '/images/Museum.jpg',
                '/images/dagat.jpg',
                '/images/Munispyo2.jpg',
            ]),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            //'author_id' => 1,
            'status' => fake()->randomElement(['draft', 'published', 'published', 'published', 'archived']),
        ];
    }
}

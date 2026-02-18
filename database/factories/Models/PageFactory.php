<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);
        return [
            'logo' => 'placeholder_logo.png',
            'title' => $title,
            'display_title' => Str::limit($title, 20),
            'slug' => 'NGA-' . Str::slug($title),
            'tagline' => 'Placeholder tagline',
            'description' => 'Placeholder description',
            'mission' => 'Placeholder mission statement',
            'vision' => 'Placeholder vision statement',
            'services_offered' => null,
            'organization' => null,
            'published_at' => fake()->dateTimeBetween('-2 year', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
        ];
    }
}

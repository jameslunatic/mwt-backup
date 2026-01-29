<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransparencyDocFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);
        $category_string = fake()->randomElement(['financialreport', 'procurement', 'projects', 'ordinances', 'resolutions']);
        $fileMetadata = [
            'original_name' => fake()->slug() . '.pdf',
            'filename' => fake()->uuid() . '_' . fake()->slug() . '.pdf',
            'path' => 'transparency_docs/' . fake()->slug() . '.pdf',
            'size' => fake()->numberBetween(10000, 500000),
            'mime_type' => 'application/pdf',
            'uploaded_at' => now()->toIso8601String(),
        ];

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'description' => fake()->paragraph(2),
            'file' => $fileMetadata,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'category' => $category_string,
        ];
    }
}

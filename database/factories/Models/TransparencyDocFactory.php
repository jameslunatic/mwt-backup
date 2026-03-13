<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransparencyDocFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'transparency' => ['financial_report', 'procurement', 'projects', 'ordinances', 'resolutions'],
            'citizencharter' => ['service_standards', 'step-by-step_guide', 'forms', 'policies'],
            'registration' => ['business_registration', 'requirements', 'fees_taxes', 'procedures', 'renewal'],
            'safety' => ['safety_protocols', 'certification', 'inspection', 'training', 'compliance'],
        ];

        $category = fake()->randomElement(array_keys($categories));
        $subcategory = fake()->randomElement($categories[$category]);

        $title = fake()->sentence(4);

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
            'published_at' => fake()->dateTimeBetween('-4 year', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'category' => $category,
            'subcategory' => $subcategory,
        ];
    }
}

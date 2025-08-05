<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'filename' => fake()->uuid() . '.jpg',
            'original_name' => fake()->words(3, true) . '.jpg',
            'file_path' => '/storage/photos/' . fake()->uuid() . '.jpg',
            'file_size' => fake()->numberBetween(100000, 5000000),
            'mime_type' => 'image/jpeg',
            'alt_text' => fake()->sentence(3),
            'uploaded_by' => 1,
            'uploaded_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

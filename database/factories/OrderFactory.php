<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $order_number = fake()->unique()->numberBetween(1, 100);
        $category_string = fake()->randomElement(['administrative', 'executive']);
        $published_at_string = fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s');

        $categoryPrefix = strtolower(substr($category_string, 0, 1) . 'o');
        $orderNumberPadded = str_pad($order_number, 3, '0', STR_PAD_LEFT);
        $year = date('Y', strtotime($published_at_string));

        $slug = "{$categoryPrefix}-{$orderNumberPadded}-{$year}";

        $fakeFileName = fake()->slug() . '.pdf';
        $fakeFilePath = 'orders/' . $fakeFileName;

        $fileMetadata = [
            'original_name' => $fakeFileName,
            'filename' => fake()->uuid() . '_' . $fakeFileName,
            'path' => $fakeFilePath,
            'size' => fake()->numberBetween(10000, 500000), // Fake file size in bytes
            'mime_type' => 'application/pdf',
            'uploaded_at' => now()->toIso8601String(),
        ];

        return [
            'order_number' => $order_number,
            'category' => $category_string,
            'slug' => $slug,
            'description' => fake()->paragraph(2),
            'file' => json_encode($fileMetadata),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'published_at' => $published_at_string,
        ];
    }
}

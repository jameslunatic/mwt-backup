<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

class OfficialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'department_id' => 1,
            'photo' => fake()->imageUrl(200, 200, 'people'),
            'bio' => fake()->paragraph(3),
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}

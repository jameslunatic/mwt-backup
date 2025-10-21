<?php

namespace Database\Factories;

use App\Models\Award;
use Illuminate\Database\Eloquent\Factories\Factory;

class AwardFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Award::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(3),
            'recipient' => $this->faker->name,
            'date_awarded' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'category' => $this->faker->randomElement(['individual', 'organization', 'department']),
            'image_path' => fake()->randomElement([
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
        ];
    }
}

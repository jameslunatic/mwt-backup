<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Models\AboutMunicipality;

class AboutMunicipalityFactory extends Factory
{
    protected $model = AboutMunicipality::class;

    public function definition()
    {
        return [
            'description' => $this->faker->paragraphs(3, true),
            'image' => null,
            'motto' => 'Motto placeholder',
            'mission' => 'Mission placeholder',
            'vision' => 'Vision placeholder',
            'municipality_gallery' => [
                [
                    'name' => 'Gallery Item 1',
                    'excerpt' => 'Gallery excerpt',
                    'category' => 'general',
                    'image' => 'gallery1.jpg',
                ],
            ],
        ];
    }
}

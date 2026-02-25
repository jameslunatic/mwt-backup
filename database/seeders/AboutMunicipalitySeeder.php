<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutMunicipality;

class AboutMunicipalitySeeder extends Seeder
{
    public function run(): void
    {
        AboutMunicipality::create([
            'description' => 'The Municipality of Camarines Sur is a vibrant and progressive local government unit located in the heart of the Bicol Region. Our municipality is blessed with rich natural resources, a diverse cultural heritage, and a warm, hospitable community.

                            We are committed to fostering sustainable development while preserving our unique traditions and cultural identity. Our local government works tirelessly to provide efficient public services, promote economic growth, and ensure the well-being of all our constituents.',
            'image' => 'images/about/municipality.jpg',
            'motto' => 'Through collaborative governance and community participation, we strive to create a municipality that serves as a model of excellence in local governance and sustainable development.',
            // 'mission' => 'Mission placeholder text to be replaced.',
            // 'vision' => 'Vision placeholder text to be replaced.',
            'municipality_gallery' => [
                [
                    'name' => 'Gallery Image 1',
                    'excerpt' => 'Gallery excerpt placeholder',
                    'category' => 'general',
                    'image' => 'gallery-image-1.jpg',
                ],
            ],
        ]);
    }
}

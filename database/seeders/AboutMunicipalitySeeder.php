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
            'image' => 'images/Munispyo2.jpg',
            'motto' => 'Through collaborative governance and community participation, we strive to create a municipality that serves as a model of excellence in local governance and sustainable development.',
            // 'mission' => 'Mission placeholder text to be replaced.',
            // 'vision' => 'Vision placeholder text to be replaced.',
            'municipality_gallery' => [
                [
                    'name' => 'Municipal Hall',
                    'excerpt' => 'The heart of our local government operations',
                    'category' => 'Government',
                    'image' => '/images/Munispyo2.jpg',
                ],
                [
                    'name' => 'Community Center',
                    'excerpt' => 'Where our community gathers for events and celebrations',
                    'category' => 'Community',
                    'image' => '/images/MultiPurposeHall.webp',
                ],
                [
                    'name' => 'Public Market',
                    'excerpt' => 'The bustling center of commerce and trade',
                    'category' => 'Commerce',
                    'image' => '/images/publicMarket.jpg',
                ],
                [
                    'name' => 'Town Plaza',
                    'excerpt' => 'A peaceful place for recreation and community events',
                    'category' => 'Recreation',
                    'image' => '/images/plaza.webp',
                ],
            ],
        ]);
    }
}

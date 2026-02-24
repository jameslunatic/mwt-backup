<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutMunicipality;

class AboutMunicipalitySeeder extends Seeder
{
    public function run(): void
    {
        AboutMunicipality::create([
            'description' => 'Placeholder description for the municipality about page. Replace this with actual content.',
            'image' => 'images/about/municipality.jpg',
            'motto' => 'Municipality Motto Placeholder',
            'mission' => 'Mission placeholder text to be replaced.',
            'vision' => 'Vision placeholder text to be replaced.',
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

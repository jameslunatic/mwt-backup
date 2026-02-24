<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutOrigin;

class AboutOriginSeeder extends Seeder
{
    public function run(): void
    {
        AboutOrigin::create([
            'primary_image' => [
                'title' => 'Primary Image Placeholder',
                'excerpt' => 'Primary image excerpt to be replaced',
                'image' => 'images/about/origin-primary.jpg',
            ],
            'origins' => [
                [
                    'time_period_name' => 'Origin Period 1',
                    'year_span' => '1900-1920',
                    'image' => 'images/about/origin-1.jpg',
                    'image_excerpt' => 'Excerpt placeholder',
                    'description' => 'Origin description placeholder',
                ],
            ],
            'historical_foundation' => [
                [
                    'year' => '1900',
                    'description' => 'Historical foundation description placeholder',
                ],
            ],
            'patron_saint' => [
                'description' => 'Patron saint description placeholder',
                'image' => 'images/about/patron-saint.jpg',
                'image_excerpt' => 'Excerpt placeholder',
            ],
            'religious_info' => [
                'religious_observances' => 'Observances placeholder',
                'spiritual_significance' => 'Spiritual significance placeholder',
            ],
            'traditions_customs' => [
                'description' => 'Traditions and customs placeholder',
                'image' => 'images/about/tradition.jpg',
                'image_excerpt' => 'Excerpt placeholder',
            ],
            'modern_celebrations' => [
                'description' => 'Modern celebrations placeholder',
                'community_involvement' => 'Community involvement placeholder',
            ],
            'fiesta_gallery' => [
                [
                    'title' => 'Fiesta Image 1',
                    'image' => 'images/about/fiesta-1.jpg',
                    'image_excerpt' => 'Excerpt placeholder',
                    'category' => 'fiesta',
                ],
            ],
        ]);
    }
}

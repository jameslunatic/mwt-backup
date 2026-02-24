<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Models\AboutOrigin;

class AboutOriginFactory extends Factory
{
    protected $model = AboutOrigin::class;

    public function definition()
    {
        return [
            'primary_image' => [
                'title' => 'Primary Image',
                'excerpt' => 'Primary image excerpt',
                'image' => 'primary.jpg',
            ],
            'origins' => [
                [
                    'time_period_name' => 'Origin Period',
                    'year_span' => '1900-1950',
                    'image' => 'origin1.jpg',
                    'image_excerpt' => 'Excerpt',
                    'description' => 'Origin description placeholder',
                ],
            ],
            'historical_foundation' => [
                [
                    'year' => '1900',
                    'description' => 'Foundation description placeholder',
                ],
            ],
            'patron_saint' => [
                'description' => 'Patron saint description',
                'image' => 'saint.jpg',
                'image_excerpt' => 'Excerpt',
            ],
            'religious_info' => [
                'religious_observances' => 'Observances placeholder',
                'spiritual_significance' => 'Significance placeholder',
            ],
            'traditions_customs' => [
                'description' => 'Traditions placeholder',
                'image' => 'tradition.jpg',
                'image_excerpt' => 'Excerpt',
            ],
            'modern_celebrations' => [
                'description' => 'Modern celebrations placeholder',
                'community_involvement' => 'Community placeholder',
            ],
            'fiesta_gallery' => [
                [
                    'title' => 'Fiesta 1',
                    'image' => 'fiesta1.jpg',
                    'image_excerpt' => 'Excerpt',
                    'category' => 'fiesta',
                ],
            ],
        ];
    }
}

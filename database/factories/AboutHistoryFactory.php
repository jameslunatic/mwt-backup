<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Models\AboutHistory;

class AboutHistoryFactory extends Factory
{
    protected $model = AboutHistory::class;

    public function definition()
    {
        return [
            'primary_image' => [
                'title' => 'Primary Image',
                'excerpt' => 'Primary image excerpt',
                'image' => 'history_primary.jpg',
            ],
            'early_beginnings' => [
                [
                    'time_period' => 'Early',
                    'description' => 'Early beginnings placeholder',
                    'image' => 'early.jpg',
                    'image_excerpt' => 'Excerpt',
                ],
            ],
            'historical_milestone' => [
                [
                    'year' => '1950',
                    'description' => 'Milestone placeholder',
                ],
            ],
            'spanish_period' => [
                'time_period' => 'Spanish Era',
                'description' => 'Spanish period placeholder',
                'image' => 'spanish.jpg',
                'image_excerpt' => 'Excerpt',
                'key_developments' => ['development1'],
                'cultural_impact' => 'Impact placeholder',
            ],
            'american_period' => [
                'time_period' => 'American Era',
                'description' => 'American period placeholder',
                'image' => 'american.jpg',
                'image_excerpt' => 'Excerpt',
                'key_developments' => ['developmentA'],
                'cultural_impact' => 'Impact placeholder',
            ],
            'post_independence' => [
                'time_period' => 'Post Independence',
                'description' => 'Post independence placeholder',
                'highlight' => [
                    'year' => '2000',
                    'feat' => 'Highlight feat',
                    'excerpt' => 'Excerpt',
                ],
            ],
            'modern_developments' => [
                'time_period' => 'Modern',
                'description' => 'Modern developments placeholder',
                'image' => 'modern.jpg',
                'image_excerpt' => 'Excerpt',
                'highlight' => [
                    'year' => '2020',
                    'feat' => 'Feat placeholder',
                ],
            ],
            'heritage_traditions' => [
                'highlights' => [
                    ['image' => 'heritage.jpg', 'title' => 'Heritage', 'description' => 'Desc'],
                ],
                'heritage_description' => 'Heritage description placeholder',
            ],
            'historical_timeline' => [
                [
                    'year' => '1900',
                    'event' => 'Timeline event placeholder',
                ],
            ],
        ];
    }
}

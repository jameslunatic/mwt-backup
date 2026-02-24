<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutHistory;

class AboutHistorySeeder extends Seeder
{
    public function run(): void
    {
        AboutHistory::create([
            'primary_image' => [
                'title' => 'History Primary Image',
                'excerpt' => 'Primary image excerpt placeholder',
                'image' => 'images/about/history-primary.jpg',
            ],
            'early_beginnings' => [
                [
                    'time_period' => 'Early Beginnings',
                    'description' => 'Early beginnings description placeholder',
                    'image' => 'images/about/early.jpg',
                    'image_excerpt' => 'Excerpt placeholder',
                ],
            ],
            'historical_milestone' => [
                [
                    'year' => '1950',
                    'description' => 'Historical milestone placeholder',
                ],
            ],
            'spanish_period' => [
                'time_period' => 'Spanish Period',
                'description' => 'Spanish period description placeholder',
                'image' => 'images/about/spanish.jpg',
                'image_excerpt' => 'Excerpt placeholder',
                'key_developments' => ['development placeholder'],
                'cultural_impact' => 'Cultural impact placeholder',
            ],
            'american_period' => [
                'time_period' => 'American Period',
                'description' => 'American period description placeholder',
                'image' => 'images/about/american.jpg',
                'image_excerpt' => 'Excerpt placeholder',
                'key_developments' => ['development placeholder'],
                'cultural_impact' => 'Cultural impact placeholder',
            ],
            'post_independence' => [
                'time_period' => 'Post Independence',
                'description' => 'Post independence description placeholder',
                'highlight' => [
                    'year' => '2000',
                    'feat' => 'Highlight placeholder',
                    'excerpt' => 'Excerpt placeholder',
                ],
            ],
            'modern_developments' => [
                'time_period' => 'Modern Developments',
                'description' => 'Modern developments description placeholder',
                'image' => 'images/about/modern.jpg',
                'image_excerpt' => 'Excerpt placeholder',
                'highlight' => [
                    'year' => '2020',
                    'feat' => 'Modern feat placeholder',
                ],
            ],
            'heritage_traditions' => [
                'highlights' => [
                    ['image' => 'images/about/heritage.jpg', 'title' => 'Heritage 1', 'description' => 'Desc placeholder'],
                ],
                'heritage_description' => 'Heritage description placeholder',
            ],
            'historical_timeline' => [
                [
                    'year' => '1900',
                    'event' => 'Historical event placeholder',
                ],
            ],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Album;
use Illuminate\Support\Str;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        $albums = [
            [
                'title' => 'Natural Attractions',
                'slug' => 'natural-attractions',
                'description' => 'Collection of natural landscapes and scenic spots',
                'status' => 'published',
                'published_at' => now()
            ],
            [
                'title' => 'Historical Attractions',
                'slug' => 'historical-attractions',
                'description' => 'Collection of historical landmarks and heritage sites',
                'status' => 'published',
                'published_at' => now()
            ],
            [
                'title' => 'Religious Attractions',
                'slug' => 'religious-attractions',
                'description' => 'Collection of religious sites and sacred places',
                'status' => 'published',
                'published_at' => now()
            ],
            [
                'title' => 'Cultural Attractions',
                'slug' => 'cultural-attractions',
                'description' => 'Collection of cultural heritage and traditional sites',
                'status' => 'published',
                'published_at' => now()
            ],
            [
                'title' => 'Explore & Have Fun',
                'slug' => 'explore-have-fun',
                'description' => 'Collection of fun activities and exciting places',
                'status' => 'published',
                'published_at' => now()
            ]
        ];

        foreach ($albums as $album) {
            Album::create($album);
        }
    }
}

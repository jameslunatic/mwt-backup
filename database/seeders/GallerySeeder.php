<?php

namespace Database\Seeders;

use App\Models\Models\Album;
use App\Models\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // Get all published albums
        $albums = Album::where('status', 'published')->get();
        
        if ($albums->isEmpty()) {
            // If no albums exist, create some gallery items without album association
            Gallery::factory(10)->create();
            return;
        }

        // Create 5-10 gallery items for each album
        $albums->each(function ($album) {
            $count = rand(5, 10);
            Gallery::factory($count)->create([
                'album_id' => $album->id,
            ]);
        });

        // Create some gallery items without album association
        Gallery::factory(5)->create([
            'album_id' => null,
        ]);
    }
}

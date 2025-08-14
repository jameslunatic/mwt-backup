<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'urgent',
            'announcement',
            'covid-19',
            'maintenance',
            'holiday',
            'job-opening',
            'traffic',
            'weather',
            'power-interruption',
            'public-safety',
        ];

        foreach ($tags as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }
    }
}

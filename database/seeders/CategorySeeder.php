<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Announcements',
            'Public Advisories',
            'Events',
            'Health',
            'Education',
            'Infrastructure',
            'Disaster Response',
            'Community',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}

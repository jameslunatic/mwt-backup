<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'System Admin',
            'email' => 'system@municipality.local',
            'password' => bcrypt('AdminPassword123!'), // Change this after first login
            'role' => 'admin',
        ]);

        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            NewsSeeder::class,
            EventSeeder::class,
            GallerySeeder::class,
            OfficialSeeder::class,
            DepartmentSeeder::class,
            DownloadSeeder::class,
            BidSeeder::class,
            TransparencyDocSeeder::class,
            PageSeeder::class,
            SiteSettingSeeder::class,
            MediaSeeder::class,
        ]);
    }
}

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
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'System Admin',
            'username' => 'admin',
            'email' => 'system@municipality.local',
            'password' => bcrypt('AdminPassword123!'), // Change this after first login
            'role' => 'admin',
        ],);

        User::create([
            'name' => 'User 1',
            'username' => 'user1',
            'email' => 'test1@example.com',
            'password' => bcrypt('password'),
            'role' => 'editor',
        ]);

        User::create([
            'name' => 'User 2',
            'username' => 'user2',
            'email' => 'test2@example.com',
            'password' => bcrypt('password'),
            'role' => 'editor',
        ]);

        $this->call([
            CategorySeeder::class,
            AwardSeeder::class,
            TagSeeder::class,
            NewsSeeder::class,
            EventSeeder::class,
            GallerySeeder::class,
            DownloadSeeder::class,
            BidSeeder::class,
            TransparencyDocSeeder::class,
            PageSeeder::class,
            // About pages seeders
            AboutMunicipalitySeeder::class,
            AboutOriginSeeder::class,
            AboutHistorySeeder::class,
            SiteSettingSeeder::class,
            MediaSeeder::class,
            OrderSeeder::class,
        ]);
    }
}

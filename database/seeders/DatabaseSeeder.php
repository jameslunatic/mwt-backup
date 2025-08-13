<?php
namespace Database\Seeders;

use App\Models\Award;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AwardSeeder::class,
        ]);
    }
}

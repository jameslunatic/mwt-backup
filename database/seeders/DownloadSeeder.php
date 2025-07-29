<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Download;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        Download::factory(10)->create();
    }
}

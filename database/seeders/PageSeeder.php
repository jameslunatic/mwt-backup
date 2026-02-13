<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::factory(10)->create();
    }
}

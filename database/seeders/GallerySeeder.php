<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Gallery::factory(10)->create();
    }
}

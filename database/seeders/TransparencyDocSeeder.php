<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\TransparencyDoc;

class TransparencyDocSeeder extends Seeder
{
    public function run(): void
    {
        TransparencyDoc::factory(10)->create();
    }
}

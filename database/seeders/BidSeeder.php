<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Bid;

class BidSeeder extends Seeder
{
    public function run(): void
    {
        Bid::factory(10)->create();
    }
}

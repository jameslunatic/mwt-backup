<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Award;
use App\Models\User;

class AwardSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->all();
        Award::factory(20)->create([
            'user_id' => fake()->randomElement($users),
        ]);
    }
}

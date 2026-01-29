<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\TransparencyDoc;
// use App\Models\User;

class TransparencyDocSeeder extends Seeder
{
    public function run(): void
    {
        // Get all user IDs from your seeded users
        // $users = User::pluck('id')->all();

        // Create 10 transparency docs, each linked to a random user
        // TransparencyDoc::factory(10)->create([
        //     'user_id' => fake()->randomElement($users),
        // ]);
        TransparencyDoc::factory(10)->create();
    }
}

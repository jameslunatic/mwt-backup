<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Page;
use App\Models\User;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->all();
        Page::factory(10)->create([
            'author_id' => fake()->randomElement($users),
        ]);
    }
}

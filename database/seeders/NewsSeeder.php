<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\News;
use App\Models\User;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->all();
        News::factory(10)->create([
            'author_id' => fake()->randomElement($users),
        ]);
    }
}

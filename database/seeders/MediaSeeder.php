<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Media;
use App\Models\User;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->all();
        Media::factory(10)->create([
            'uploaded_by' => fake()->randomElement($users),
        ]);
    }
}

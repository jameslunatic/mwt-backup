<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Event;
use App\Models\User;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->all();
        Event::factory(10)->create([
            'author_id' => fake()->randomElement($users),
        ]);
    }
}

<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Official;
use App\Models\Models\Department;

class OfficialSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::pluck('id')->all();
        Official::factory(10)->create([
            'department_id' => fake()->randomElement($departments),
        ]);
    }
}

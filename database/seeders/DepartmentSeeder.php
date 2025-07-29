<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Department;
use App\Models\Models\Official;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::factory(10)->create();
        $officials = Official::pluck('id')->all();
        foreach (Department::all() as $department) {
            $department->head_id = fake()->randomElement($officials);
            $department->save();
        }
    }
}

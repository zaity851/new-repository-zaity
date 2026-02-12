<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\User;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('user_type', 1)->first();
        $hr = User::where('user_type', 2)->first();

        Department::create([
            'name' => 'IT Department',
            'location' => 'Block A, Level 3',
            'manager_id' => $admin ? $admin->id : null,
        ]);

        Department::create([
            'name' => 'Human Resources',
            'location' => 'Block B, Level 1',
            'manager_id' => $hr ? $hr->id : null,
        ]);

        Department::create([
            'name' => 'Finance',
            'location' => 'Block A, Level 2',
            'manager_id' => $admin ? $admin->id : null,
        ]);
    }
}

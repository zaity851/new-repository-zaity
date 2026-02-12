<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leave;
use App\Models\User;

class LeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@zaity.com')->first();
        $employee = User::where('email', 'employee@zaity.com')->first();

        if ($employee && $admin) {
            // Approved Leave
            Leave::create([
                'user_id' => $employee->id,
                'leave_type' => 'Annual Leave',
                'begin_date' => '2026-03-01',
                'end_date' => '2026-03-05',
                'number_leave' => 5,
                'is_approved' => true,
                'approved_by' => $admin->id,
            ]);

            // Pending Leave
            Leave::create([
                'user_id' => $employee->id,
                'leave_type' => 'Sick Leave',
                'begin_date' => '2026-03-10',
                'end_date' => '2026-03-10',
                'number_leave' => 1,
                'is_approved' => false,
                'approved_by' => null,
            ]);
        }
    }
}

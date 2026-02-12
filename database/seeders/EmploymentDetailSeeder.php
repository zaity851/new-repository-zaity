<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmploymentDetail;
use App\Models\User;
use App\Models\Department;

class EmploymentDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@zaity.com')->first();
        $hr = User::where('email', 'hr@zaity.com')->first();
        $employee = User::where('email', 'employee@zaity.com')->first();

        $itDept = Department::where('name', 'IT Department')->first();
        $hrDept = Department::where('name', 'Human Resources')->first();

        if ($admin && $itDept) {
            EmploymentDetail::create([
                'user_id' => $admin->id,
                'department_id' => $itDept->id,
                'salary' => 10000.00,
                'epf_no' => 'EPF-ADM-001',
                'socso_nu' => 'SOC-ADM-001',
                'taxid' => 'TAX-ADM-001',
                'number_holiday_leave' => 20,
                'number_sick_leave' => 14,
            ]);
        }

        if ($hr && $hrDept) {
            EmploymentDetail::create([
                'user_id' => $hr->id,
                'department_id' => $hrDept->id,
                'salary' => 8000.00,
                'epf_no' => 'EPF-HR-001',
                'socso_nu' => 'SOC-HR-001',
                'taxid' => 'TAX-HR-001',
                'number_holiday_leave' => 18,
                'number_sick_leave' => 14,
            ]);
        }

        if ($employee && $itDept) {
            EmploymentDetail::create([
                'user_id' => $employee->id,
                'department_id' => $itDept->id,
                'salary' => 4500.00,
                'epf_no' => 'EPF-EMP-001',
                'socso_nu' => 'SOC-EMP-001',
                'taxid' => 'TAX-EMP-001',
                'number_holiday_leave' => 14,
                'number_sick_leave' => 14,
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'user_type' => 1,
            'first_name' => 'System',
            'last_name' => 'Admin',
            'gender' => 'Male',
            'dob' => '1990-01-01',
            'race' => 'Other',
            'religion' => 'Other',
            'address' => 'Admin HQ',
            'phone' => '0123456789',
            'email' => 'admin@zaity.com',
            'password' => Hash::make('password'),
        ]);

        // HR User
        User::create([
            'user_type' => 2,
            'first_name' => 'Jane',
            'last_name' => 'HR',
            'gender' => 'Female',
            'dob' => '1992-05-15',
            'race' => 'Other',
            'religion' => 'Other',
            'address' => 'HR Office',
            'phone' => '0123456780',
            'email' => 'hr@zaity.com',
            'password' => Hash::make('password'),
        ]);

        // Employee User
        User::create([
            'user_type' => 3,
            'first_name' => 'John',
            'last_name' => 'Employee',
            'gender' => 'Male',
            'dob' => '1995-10-20',
            'race' => 'Other',
            'religion' => 'Other',
            'address' => 'Main Office',
            'phone' => '0123456781',
            'email' => 'employee@zaity.com',
            'password' => Hash::make('password'),
        ]);
    }
}

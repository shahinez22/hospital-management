<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Dr. Sarah Admin',
                'email' => 'admin@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '021-111-1001',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'female',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Dr. John Smith',
                'email' => 'doctor1@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'doctor',
                'phone' => '021-111-1002',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'male',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Dr. Emily Johnson',
                'email' => 'doctor2@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'doctor',
                'phone' => '021-111-1003',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'female',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Dr. Michael Brown',
                'email' => 'doctor3@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'doctor',
                'phone' => '021-111-1004',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'male',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Alice Reception',
                'email' => 'receptionist@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'receptionist',
                'phone' => '021-111-1005',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'female',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Nurse Rachel',
                'email' => 'nurse@hospital.com',
                'password' => Hash::make('password123'),
                'role' => 'nurse',
                'phone' => '021-111-1006',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'female',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Bob Patient',
                'email' => 'patient1@test.com',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '021-111-1007',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'male',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'patient2@test.com',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '021-111-1008',
                'is_active' => true,
                'is_verified' => true,
                'gender' => 'female',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}

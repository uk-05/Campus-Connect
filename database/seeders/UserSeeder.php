<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $cafeteria = Department::where('slug', 'cafeteria')->firstOrFail();
        $library = Department::where('slug', 'library')->firstOrFail();
        $lab = Department::where('slug', 'laboratory-it')->firstOrFail();
        $teaching = Department::where('slug', 'teaching-academic')->firstOrFail();

        $users = [
            // Demo Student
            [
                'name' => 'Ayesha Khan',
                'email' => 'student@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_STUDENT,
                'department_id' => null,
                'student_id' => 'CS-2024-001',
                'phone' => '+92 300 1234567',
            ],
            // Additional Students for richer realistic analytics
            [
                'name' => 'Bilal Ahmed',
                'email' => 'bilal.ahmed@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_STUDENT,
                'department_id' => null,
                'student_id' => 'SE-2024-014',
                'phone' => '+92 301 2345678',
            ],
            [
                'name' => 'Fatima Noor',
                'email' => 'fatima.noor@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_STUDENT,
                'department_id' => null,
                'student_id' => 'IT-2023-029',
                'phone' => '+92 302 3456789',
            ],
            // Departmental Administrators (no public registration)
            [
                'name' => 'Cafeteria Administrator',
                'email' => 'cafeteria@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_DEPT_ADMIN,
                'department_id' => $cafeteria->id,
                'student_id' => null,
                'phone' => '+92 42 35001001',
            ],
            [
                'name' => 'Library Administrator',
                'email' => 'library@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_DEPT_ADMIN,
                'department_id' => $library->id,
                'student_id' => null,
                'phone' => '+92 42 35001002',
            ],
            [
                'name' => 'Laboratory / IT Administrator',
                'email' => 'lab@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_DEPT_ADMIN,
                'department_id' => $lab->id,
                'student_id' => null,
                'phone' => '+92 42 35001003',
            ],
            [
                'name' => 'Teaching / Academic Administrator',
                'email' => 'teaching@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_DEPT_ADMIN,
                'department_id' => $teaching->id,
                'student_id' => null,
                'phone' => '+92 42 35001004',
            ],
            // Super Administrator
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@campusconnect.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SUPER_ADMIN,
                'department_id' => null,
                'student_id' => null,
                'phone' => '+92 42 35000001',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, ['email_verified_at' => now()])
            );
        }
    }
}

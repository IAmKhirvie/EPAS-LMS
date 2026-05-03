<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@epas-e.com'],
            [
                'student_id' => 'MAR000000000001',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Admin',
                'middle_name' => '',
                'last_name' => 'User',
                'ext_name' => '',
                'role' => 'admin',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Instructor 1
        DB::table('users')->updateOrInsert(
            ['email' => 'instructor1@epas-e.com'],
            [
                'student_id' => 'MAR000000000002',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Instructor',
                'middle_name' => '',
                'last_name' => 'One',
                'ext_name' => '',
                'role' => 'instructor',
                'section' => 'S8B1',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Student 1 (S8A1)
        DB::table('users')->updateOrInsert(
            ['email' => 'student1@epas-e.com'],
            [
                'student_id' => 'MAR000000000003',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Student',
                'middle_name' => 'A',
                'last_name' => 'One',
                'ext_name' => '',
                'role' => 'student',
                'section' => 'S8A1',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Student 2 (S8A1)
        DB::table('users')->updateOrInsert(
            ['email' => 'student2@epas-e.com'],
            [
                'student_id' => 'MAR000000000004',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Student',
                'middle_name' => 'B',
                'last_name' => 'Two',
                'ext_name' => '',
                'role' => 'student',
                'section' => 'S8A1',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Student 3 (S8B1)
        DB::table('users')->updateOrInsert(
            ['email' => 'student3@epas-e.com'],
            [
                'student_id' => 'MAR000000000005',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Student',
                'middle_name' => 'C',
                'last_name' => 'Three',
                'ext_name' => '',
                'role' => 'student',
                'section' => 'S8B1',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Instructor 2 (S8A1)
        DB::table('users')->updateOrInsert(
            ['email' => 'instructor2@epas-e.com'],
            [
                'student_id' => 'MAR000000000006',
                'password' => Hash::make('EPASe@2025'),
                'first_name' => 'Instructor',
                'middle_name' => '',
                'last_name' => 'Two',
                'ext_name' => '',
                'role' => 'instructor',
                'section' => 'S8A1',
                'department_id' => 1,
                'stat' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
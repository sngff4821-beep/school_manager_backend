<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

use App\Models\Students;

use App\Models\Teachers;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // 2. Create Teacher
        $teacherUser = User::updateOrCreate(
            ['email' => 'teacher@gmail.com'],
            [
                'name' => 'Teacher One',
                'password' => Hash::make('12345678'),
                'role' => 'teacher',
            ]
        );

        Teachers::updateOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'subject' => 'Computer Science',
                'phone' => '012345678',
            ]
        );

        // 3. Create Student
        $studentUser = User::updateOrCreate(
            ['email' => 'student@gmail.com'],
            [
                'name' => 'Student One',
                'password' => Hash::make('12345678'),
                'role' => 'student',
            ]
        );

        Students::updateOrCreate(
            ['user_id' => $studentUser->id],
            [
                'major' => 'Information Technology',
                'year' => 2,
            ]
        );
    }
}
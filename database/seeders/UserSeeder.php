<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Admin DevAcademy',
            'email' => 'admin@devacademy.az',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        UserProfile::create(['user_id' => $admin->id]);

        // Instructor
        $instructor = User::create([
            'name' => 'Muellim Elchin',
            'email' => 'instructor@devacademy.az',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'status' => 'active',
        ]);
        $instructor->update(['bio' => 'Full-stack developer with 10+ years experience']);
        UserProfile::create(['user_id' => $instructor->id]);

        // Instructor 2
        $instructor2 = User::create([
            'name' => 'Tutor Rustam',
            'email' => 'rustam@devacademy.az',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'status' => 'active',
        ]);
        $instructor2->update(['bio' => 'Backend developer and Laravel expert']);
        UserProfile::create(['user_id' => $instructor2->id]);

        // Students
        $students = [
            ['name' => 'Ali Mammadov', 'email' => 'ali@example.com'],
            ['name' => 'Leyla Quliyeva', 'email' => 'leyla@example.com'],
            ['name' => 'Vusal Hasanov', 'email' => 'vusal@example.com'],
            ['name' => 'Aysel Rzayeva', 'email' => 'aysel@example.com'],
            ['name' => 'Ruslan Abdullayev', 'email' => 'ruslan@example.com'],
            ['name' => 'Narmin Suleymanova', 'email' => 'narmin@example.com'],
        ];

        foreach ($students as $student) {
            $user = User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
            ]);
            UserProfile::create(['user_id' => $user->id]);
        }
    }
}

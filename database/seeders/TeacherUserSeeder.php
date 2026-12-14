<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('auth.teacher_seed_password');

        if (! is_string($password) || $password === '') {
            return;
        }

        User::updateOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Преподаватель',
                'password' => $password,
                'role' => 'teacher',
            ],
        );
    }
}

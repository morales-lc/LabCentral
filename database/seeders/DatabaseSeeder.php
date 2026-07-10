<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'user_id' => 'ADM-0001',
                'role' => 'admin',
                'contact_number' => '09170000001',
                'email' => 'admin@lccdo.edu.ph',
            ],
            [
                'name' => 'John Doe',
                'user_id' => 'COO-0001',
                'role' => 'coordinator',
                'contact_number' => '09170000002',
                'email' => 'coordinator@lccdo.edu.ph',
            ],
            [
                'name' => 'John Doe',
                'user_id' => 'FAC-0001',
                'role' => 'facilitator',
                'contact_number' => '09170000003',
                'email' => 'facilitator@lccdo.edu.ph',
            ],
            [
                'name' => 'John Doe',
                'user_id' => 'INS-0001',
                'role' => 'instructor',
                'contact_number' => '09170000004',
                'email' => 'instructor@lccdo.edu.ph',
            ],
            [
                'name' => 'Jane Doe Cruz',
                'user_id' => 'STU-0001',
                'role' => 'student',
                'contact_number' => '09170000005',
                'email' => 'student@lccdo.edu.ph',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'email_verified_at' => now(),
                    'password' => 'password',
                ],
            );
        }
    }
}

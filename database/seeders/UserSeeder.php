<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => '12345678',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user1@gmail.com'],
            [
                'name' => 'User1',
                'password' => '12345678',
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user2@gmail.com'],
            [
                'name' => 'User 2',
                'password' => '12345678',
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DefaultUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin account
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // HR account
        User::firstOrCreate(
            ['email' => 'hr@example.com'],
            [
                'name' => 'HR Staff',
                'password' => Hash::make('password'),
                'role' => 'hr',
            ]
        );

        // Teacher account
        User::firstOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Demo Teacher',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]
        );
    }
}



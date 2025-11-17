<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'username' => 'superadmin',
                'email' => 'superadmin@inventory.com',
                'phone' => '+1234567890',
                'password' => Hash::make('password'),
                'role_id' => 1, // Super Admin
                'language_id' => 1, // English
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'username' => 'admin',
                'email' => 'admin@inventory.com',
                'phone' => '+1234567891',
                'password' => Hash::make('password'),
                'role_id' => 2, // Admin
                'language_id' => 1, // English
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Manager',
                'last_name' => 'User',
                'username' => 'manager',
                'email' => 'manager@inventory.com',
                'phone' => '+1234567892',
                'password' => Hash::make('password'),
                'role_id' => 3, // Manager
                'language_id' => 2, // Turkish
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Test',
                'last_name' => 'User',
                'username' => 'user',
                'email' => 'user@inventory.com',
                'phone' => '+1234567893',
                'password' => Hash::make('password'),
                'role_id' => 4, // User
                'language_id' => 1, // English
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }
}


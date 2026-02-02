<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $roles = \DB::table('roles')->pluck('id', 'name');

        User::updateOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password123'),
            'role_id' => $roles['admin'] ?? null,
        ]);

        // Create regular users (students)
        User::updateOrCreate([
            'email' => 'john@example.com'
        ], [
            'name' => 'John Doe',
            'password' => bcrypt('password123'),
            'role_id' => $roles['student'] ?? null,
        ]);

        User::updateOrCreate([
            'email' => 'jane@example.com'
        ], [
            'name' => 'Jane Smith',
            'password' => bcrypt('password123'),
            'role_id' => $roles['student'] ?? null,
        ]);

        User::updateOrCreate([
            'email' => 'ahmed@example.com'
        ], [
            'name' => 'Ahmed Hassan',
            'password' => bcrypt('password123'),
            'role_id' => $roles['student'] ?? null,
        ]);

        // Create additional admin (optional)
        User::updateOrCreate([
            'email' => 'admin2@example.com'
        ], [
            'name' => 'Admin User 2',
            'password' => bcrypt('password123'),
            'role_id' => $roles['admin'] ?? null,
        ]);

        // Create some plain "user" accounts
        User::updateOrCreate([
            'email' => 'user1@example.com'
        ], [
            'name' => 'User One',
            'password' => bcrypt('password123'),
            'role_id' => $roles['user'] ?? null,
        ]);

        User::updateOrCreate([
            'email' => 'user2@example.com'
        ], [
            'name' => 'User Two',
            'password' => bcrypt('password123'),
            'role_id' => $roles['user'] ?? null,
        ]);

        User::updateOrCreate([
            'email' => 'user3@example.com'
        ], [
            'name' => 'User Three',
            'password' => bcrypt('password123'),
            'role_id' => $roles['user'] ?? null,
        ]);
    }
}

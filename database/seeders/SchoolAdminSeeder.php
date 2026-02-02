<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SchoolAdminSeeder extends Seeder
{
    public function run(): void
    {
        $roles = \DB::table('roles')->pluck('id', 'name');

        User::updateOrCreate(
            ['email' => 'admin@school.test'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'role_id' => $roles['admin'] ?? null]
        );
    }
}

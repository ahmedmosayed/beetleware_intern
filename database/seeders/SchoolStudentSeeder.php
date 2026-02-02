<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SchoolStudentSeeder extends Seeder
{
    public function run(): void
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        User::factory()->count(10)->create(['role_id' => $roles['student'] ?? null]);
    }
}

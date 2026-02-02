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
        // Call seeders in order
        $this->call([
            UserSeeder::class,
            TagSeeder::class,
            ProjectSeeder::class,
            TaskSeeder::class,
            CommentSeeder::class,
            TaskTagSeeder::class,

            // School seeders
            \Database\Seeders\SchoolAdminSeeder::class,
            \Database\Seeders\SchoolStudentSeeder::class,
            \Database\Seeders\SchoolCourseSeeder::class,
            \Database\Seeders\SchoolEnrollmentSeeder::class,
            \Database\Seeders\SchoolGradeSeeder::class,
            \Database\Seeders\SchoolAttendanceSeeder::class,
        ]);
    }
}

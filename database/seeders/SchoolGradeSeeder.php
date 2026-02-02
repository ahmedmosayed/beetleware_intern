<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Enrollment;

class SchoolGradeSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = Enrollment::all();

        foreach ($enrollments as $enrollment) {
            if (rand(0, 1)) {
                Grade::updateOrCreate([
                    'student_id' => $enrollment->student_id,
                    'course_id' => $enrollment->course_id,
                ], ['grade_value' => rand(50, 100), 'notes' => 'Auto-generated']);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Carbon\Carbon;

class SchoolEnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        $students = User::where('role_id', $roles['student'] ?? null)->take(10)->get();
        $courses = Course::all();

        foreach ($students as $student) {
            foreach ($courses as $course) {
                if (rand(0, 1)) {
                    Enrollment::updateOrCreate([
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                    ], ['enrolled_at' => Carbon::now()]);
                }
            }
        }
    }
}

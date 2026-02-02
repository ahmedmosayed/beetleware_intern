<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class SchoolCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['title' => 'Mathematics', 'code' => 'MATH101', 'description' => 'Basic Math', 'hours' => 40],
            ['title' => 'Physics', 'code' => 'PHYS101', 'description' => 'Basic Physics', 'hours' => 40],
            ['title' => 'History', 'code' => 'HIST101', 'description' => 'World History', 'hours' => 30],
        ];

        foreach ($courses as $c) {
            Course::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}

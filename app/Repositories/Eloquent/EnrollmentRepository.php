<?php

namespace App\Repositories\Eloquent;

use App\Models\Enrollment;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use Carbon\Carbon;

class EnrollmentRepository implements EnrollmentRepositoryInterface
{
    public function enroll(int $studentId, int $courseId): Enrollment
    {
        return Enrollment::create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'enrolled_at' => Carbon::now(),
        ]);
    }

    public function find(int $id): ?Enrollment
    {
        return Enrollment::find($id);
    }

    public function removeById(int $id): bool
    {
        return (bool) Enrollment::where('id', $id)->delete();
    }

    public function isEnrolled(int $studentId, int $courseId): bool
    {
        return Enrollment::where('student_id', $studentId)->where('course_id', $courseId)->exists();
    }
}

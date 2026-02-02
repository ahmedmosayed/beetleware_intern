<?php

namespace App\Services;

use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Models\Enrollment;

class EnrollmentService
{
    public function __construct(
        private EnrollmentRepositoryInterface $enrollments,
        private StudentRepositoryInterface $students,
        private CourseRepositoryInterface $courses
    ) {
    }

    public function assign(int $studentId, int $courseId): Enrollment
    {
        // ensure student and course exist
        $student = $this->students->find($studentId);
        $course = $this->courses->find($courseId);

        if (!$student || !$course) {
            throw new \InvalidArgumentException('Student or Course not found');
        }

        if ($this->enrollments->isEnrolled($studentId, $courseId)) {
            throw new \DomainException('Student already enrolled');
        }

        return $this->enrollments->enroll($studentId, $courseId);
    }

    public function removeById(int $id): bool
    {
        return $this->enrollments->removeById($id);
    }
}

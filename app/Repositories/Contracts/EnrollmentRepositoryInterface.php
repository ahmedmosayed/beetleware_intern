<?php

namespace App\Repositories\Contracts;

use App\Models\Enrollment;

interface EnrollmentRepositoryInterface
{
    public function enroll(int $studentId, int $courseId): Enrollment;

    public function find(int $id): ?Enrollment;

    public function removeById(int $id): bool;

    public function isEnrolled(int $studentId, int $courseId): bool;
}

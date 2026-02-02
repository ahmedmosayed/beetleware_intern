<?php

namespace App\Services;

use App\Repositories\Contracts\GradeRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Models\Grade;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GradeService
{
    public function __construct(
        private GradeRepositoryInterface $grades,
        private EnrollmentRepositoryInterface $enrollments
    ) {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->grades->paginate($filters, $perPage);
    }

    public function create(array $data): Grade
    {
        if (!$this->enrollments->isEnrolled($data['student_id'], $data['course_id'])) {
            throw new \DomainException('Student not enrolled in this course');
        }

        return $this->grades->create($data);
    }

    public function update(int $id, array $data): ?Grade
    {
        return $this->grades->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->grades->delete($id);
    }
}

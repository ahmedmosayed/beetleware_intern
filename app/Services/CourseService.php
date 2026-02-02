<?php

namespace App\Services;

use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Course;

class CourseService
{
    public function __construct(private CourseRepositoryInterface $courses)
    {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->courses->paginate($filters, $perPage);
    }

    public function find(int $id): ?Course
    {
        return $this->courses->find($id);
    }

    public function create(array $data): Course
    {
        return $this->courses->create($data);
    }

    public function update(int $id, array $data): ?Course
    {
        return $this->courses->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->courses->delete($id);
    }
}

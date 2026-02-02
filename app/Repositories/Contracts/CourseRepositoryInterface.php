<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Course;

interface CourseRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Course;

    public function create(array $data): Course;

    public function update(int $id, array $data): ?Course;

    public function delete(int $id): bool;
}

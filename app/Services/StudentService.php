<?php

namespace App\Services;

use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\User;

class StudentService
{
    public function __construct(private StudentRepositoryInterface $students)
    {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->students->paginate($filters, $perPage);
    }

    public function find(int $id): ?User
    {
        return $this->students->find($id);
    }

    public function create(array $data): User
    {
        return $this->students->create($data);
    }

    public function update(int $id, array $data): ?User
    {
        return $this->students->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->students->delete($id);
    }

    public function restore(int $id): ?User
    {
        return $this->students->restore($id);
    }
}

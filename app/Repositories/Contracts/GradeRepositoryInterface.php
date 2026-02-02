<?php

namespace App\Repositories\Contracts;

use App\Models\Grade;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface GradeRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Grade;

    public function create(array $data): Grade;

    public function update(int $id, array $data): ?Grade;

    public function delete(int $id): bool;
}

<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    public function getByProject(int $projectId): Collection;
    public function getById(int $id): ?Task;
    public function create(array $data): Task;
    public function update(int $id, array $data): Task;
    public function delete(int $id): bool;
    public function changeStatus(int $id, string $status): Task;
    public function getWithRelations(int $id): ?Task;
    public function getByProjectWithRelations(int $projectId): Collection;
}

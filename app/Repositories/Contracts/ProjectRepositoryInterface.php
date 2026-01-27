<?php

namespace App\Repositories\Contracts;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function getAll(int $userId): Collection;
    public function getById(int $id): ?Project;
    public function create(array $data): Project;
    public function update(int $id, array $data): Project;
    public function delete(int $id): bool;
    public function archive(int $id): Project;
    public function userProjects(int $userId): Collection;
}

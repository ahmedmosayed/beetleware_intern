<?php

namespace App\Repositories\Contracts;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

interface TagRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?Tag;
    public function create(array $data): Tag;
    public function update(int $id, array $data): Tag;
    public function delete(int $id): bool;
    public function attachToTask(int $taskId, array $tagIds): void;
    public function detachFromTask(int $taskId, int $tagId): void;
}

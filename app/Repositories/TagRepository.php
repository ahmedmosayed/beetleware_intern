<?php

namespace App\Repositories;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagRepository implements TagRepositoryInterface
{
    public function getAll(): Collection
    {
        return Tag::orderBy('name')->get();
    }

    public function getById(int $id): ?Tag
    {
        return Tag::find($id);
    }

    public function create(array $data): Tag
    {
        return Tag::create($data);
    }

    public function update(int $id, array $data): Tag
    {
        $tag = Tag::findOrFail($id);
        $tag->update($data);
        return $tag;
    }

    public function delete(int $id): bool
    {
        return Tag::destroy($id) > 0;
    }

    public function attachToTask(int $taskId, array $tagIds): void
    {
        $task = Task::findOrFail($taskId);
        $task->tags()->sync($tagIds);
    }

    public function detachFromTask(int $taskId, int $tagId): void
    {
        $task = Task::findOrFail($taskId);
        $task->tags()->detach($tagId);
    }
}

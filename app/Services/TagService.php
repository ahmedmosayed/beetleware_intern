<?php

namespace App\Services;

use App\DTOs\TagCreateDTO;
use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagService
{
    public function __construct(
        private TagRepositoryInterface $tagRepository
    ) {}

    public function getAllTags(): Collection
    {
        return $this->tagRepository->getAll();
    }

    public function getTagById(int $id): ?Tag
    {
        return $this->tagRepository->getById($id);
    }

    public function createTag(TagCreateDTO $dto): Tag
    {
        return $this->tagRepository->create($dto->toArray());
    }

    public function updateTag(int $id, array $data): Tag
    {
        return $this->tagRepository->update($id, $data);
    }

    public function deleteTag(int $id): bool
    {
        return $this->tagRepository->delete($id);
    }

    public function attachTagsToTask(int $taskId, array $tagIds): void
    {
        $this->tagRepository->attachToTask($taskId, $tagIds);
    }

    public function detachTagFromTask(int $taskId, int $tagId): void
    {
        $this->tagRepository->detachFromTask($taskId, $tagId);
    }
}

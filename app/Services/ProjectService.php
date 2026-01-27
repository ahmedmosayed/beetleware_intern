<?php

namespace App\Services;

use App\DTOs\ProjectCreateDTO;
use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository
    ) {}

    public function getUserProjects(int $userId): Collection
    {
        return $this->projectRepository->userProjects($userId);
    }

    public function getProjectById(int $id): ?Project
    {
        return $this->projectRepository->getById($id);
    }

    public function createProject(ProjectCreateDTO $dto): Project
    {
        return $this->projectRepository->create($dto->toArray());
    }

    public function updateProject(int $id, array $data): Project
    {
        $this->authorizeProjectOwner($id);
        return $this->projectRepository->update($id, $data);
    }

    public function deleteProject(int $id): bool
    {
        $this->authorizeProjectOwner($id);
        return $this->projectRepository->delete($id);
    }

    public function archiveProject(int $id): Project
    {
        $this->authorizeProjectOwner($id);
        return $this->projectRepository->archive($id);
    }

    private function authorizeProjectOwner(int $projectId): void
    {
        $project = $this->projectRepository->getById($projectId);

        if (!$project || $project->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
    }
}

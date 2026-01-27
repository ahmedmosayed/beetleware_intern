<?php

namespace App\Repositories;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAll(int $userId): Collection
    {
        return Project::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getById(int $id): ?Project
    {
        return Project::find($id);
    }

    public function create(array $data): Project
    {
        $data['user_id'] = auth()->id();
        return Project::create($data);
    }

    public function update(int $id, array $data): Project
    {
        $project = Project::findOrFail($id);
        $project->update($data);
        return $project;
    }

    public function delete(int $id): bool
    {
        return Project::destroy($id) > 0;
    }

    public function archive(int $id): Project
    {
        $project = Project::findOrFail($id);
        $project->update(['status' => 'archived']);
        return $project;
    }

    public function userProjects(int $userId): Collection
    {
        return Project::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

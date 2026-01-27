<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function getByProject(int $projectId): Collection
    {
        return Task::where('project_id', $projectId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getById(int $id): ?Task
    {
        return Task::find($id);
    }

    public function create(array $data): Task
    {
        $data['creator_id'] = auth()->id();
        return Task::create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = Task::findOrFail($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id): bool
    {
        return Task::destroy($id) > 0;
    }

    public function changeStatus(int $id, string $status): Task
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $status]);
        return $task;
    }

    /**
     * Get task with all relationships (prevents N+1)
     */
    public function getWithRelations(int $id): ?Task
    {
        return Task::with([
            'comments' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
            'tags',
            'assignee:id,name,email',
            'creator:id,name,email',
            'project:id,name'
        ])->find($id);
    }

    /**
     * Get tasks by project with relations (prevents N+1)
     */
    public function getByProjectWithRelations(int $projectId): Collection
    {
        return Task::where('project_id', $projectId)
            ->with([
                'comments',
                'tags',
                'assignee:id,name,email',
                'creator:id,name,email'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

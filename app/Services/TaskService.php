<?php

namespace App\Services;

use App\DTOs\TaskCreateDTO;
use App\DTOs\TaskUpdateDTO;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function getProjectTasks(int $projectId): Collection
    {
        return $this->taskRepository->getByProjectWithRelations($projectId);
    }

    public function getTaskById(int $id): ?Task
    {
        return $this->taskRepository->getWithRelations($id);
    }

    public function createTask(int $projectId, TaskCreateDTO $dto): Task
    {
        $data = $dto->toArray();
        $data['project_id'] = $projectId;

        return $this->taskRepository->create($data);
    }

    public function updateTask(int $id, TaskUpdateDTO $dto): Task
    {
        $task = $this->taskRepository->getById($id);
        $this->authorizeTaskModification($task);

        $this->validateTaskStatusChange($task, $dto->status);

        return $this->taskRepository->update($id, $dto->toArray());
    }

    public function deleteTask(int $id): bool
    {
        $task = $this->taskRepository->getById($id);
        $this->authorizeTaskCreator($task);

        return $this->taskRepository->delete($id);
    }

    public function changeTaskStatus(int $id, string $newStatus): Task
    {
        $task = $this->taskRepository->getWithRelations($id);
        $this->authorizeTaskModification($task);

        $this->validateTaskStatusChange($task, $newStatus);

        return $this->taskRepository->changeStatus($id, $newStatus);
    }

    private function validateTaskStatusChange(Task $task, ?string $newStatus): void
    {
        if ($newStatus === null) {
            return;
        }

        // Rule: Archived tasks can only be moved to in_progress
        if ($task->status === 'archived' && $newStatus !== 'in_progress') {
            throw ValidationException::withMessages([
                'status' => ['Archived tasks can only be moved back to in_progress'],
            ]);
        }

        // Rule: Task cannot be marked as done without at least one comment
        if ($newStatus === 'done') {
            $commentCount = $task->comments()->count();
            if ($commentCount === 0) {
                throw ValidationException::withMessages([
                    'status' => ['A task cannot be marked as done unless it has at least one comment'],
                ]);
            }
        }

        // Rule: Archived tasks cannot be edited
        if ($task->status === 'archived' && $newStatus !== 'in_progress') {
            throw ValidationException::withMessages([
                'status' => ['Archived tasks cannot be edited'],
            ]);
        }
    }

    private function authorizeTaskModification(Task $task): void
    {
        if ($task->creator_id !== auth()->id() && $task->assignee_id !== auth()->id()) {
            abort(403, 'Only task creator or assignee can modify this task');
        }
    }

    private function authorizeTaskCreator(Task $task): void
    {
        if ($task->creator_id !== auth()->id()) {
            abort(403, 'Only task creator can delete this task');
        }
    }
}

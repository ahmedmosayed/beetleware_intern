<?php

namespace App\Http\Controllers\Api\V2;

use App\DTOs\TaskCreateDTO;
use App\DTOs\TaskUpdateDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeTaskStatusRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index(int $projectId): JsonResponse
    {
        $tasks = $this->taskService->getProjectTasks($projectId);
        return response()->json(TaskResource::collection($tasks));
    }

    public function store(StoreTaskRequest $request, int $projectId): JsonResponse
    {
        $dto = TaskCreateDTO::fromRequest($request->validated());
        $task = $this->taskService->createTask($projectId, $dto);
        return response()->json(new TaskResource($task), 201);
    }

    public function show(int $projectId, int $taskId): JsonResponse
    {
        $task = $this->taskService->getTaskById($taskId);

        if (!$task || $task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        return response()->json(new TaskResource($task));
    }

    public function update(UpdateTaskRequest $request, int $projectId, int $taskId): JsonResponse
    {
        $dto = TaskUpdateDTO::fromRequest($request->validated());
        $task = $this->taskService->updateTask($taskId, $dto);
        return response()->json(new TaskResource($task));
    }

    public function destroy(int $projectId, int $taskId): JsonResponse
    {
        $this->taskService->deleteTask($taskId);
        return response()->json(['message' => 'Task deleted successfully']);
    }

    public function changeStatus(ChangeTaskStatusRequest $request, int $projectId, int $taskId): JsonResponse
    {
        $task = $this->taskService->changeTaskStatus($taskId, $request->validated('status'));
        return response()->json(new TaskResource($task));
    }
}

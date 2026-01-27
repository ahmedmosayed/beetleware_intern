<?php

namespace App\Http\Controllers\Api\V2;

use App\DTOs\ProjectCreateDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function __construct(
        private ProjectService $projectService
    ) {}

    public function index(): JsonResponse
    {
        $projects = $this->projectService->getUserProjects(auth()->id());
        return response()->json(ProjectResource::collection($projects));
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $dto = ProjectCreateDTO::fromRequest($request->validated());
        $project = $this->projectService->createProject($dto);
        return response()->json(new ProjectResource($project), 201);
    }

    public function show(int $id): JsonResponse
    {
        $project = $this->projectService->getProjectById($id);

        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        return response()->json(new ProjectResource($project));
    }

    public function update(UpdateProjectRequest $request, int $id): JsonResponse
    {
        $project = $this->projectService->updateProject($id, $request->validated());
        return response()->json(new ProjectResource($project));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->projectService->deleteProject($id);
        return response()->json(['message' => 'Project deleted successfully']);
    }

    public function archive(int $id): JsonResponse
    {
        $project = $this->projectService->archiveProject($id);
        return response()->json(new ProjectResource($project));
    }
}

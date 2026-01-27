<?php

namespace App\Http\Controllers\Api\V2;

use App\DTOs\TagCreateDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\AttachTagsRequest;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    public function __construct(
        private TagService $tagService
    ) {}

    public function index(): JsonResponse
    {
        $tags = $this->tagService->getAllTags();
        return response()->json(TagResource::collection($tags));
    }

    public function store(StoreTagRequest $request): JsonResponse
    {
        $dto = TagCreateDTO::fromRequest($request->validated());
        $tag = $this->tagService->createTag($dto);
        return response()->json(new TagResource($tag), 201);
    }

    public function show(int $id): JsonResponse
    {
        $tag = $this->tagService->getTagById($id);

        if (!$tag) {
            return response()->json(['error' => 'Tag not found'], 404);
        }

        return response()->json(new TagResource($tag));
    }

    public function update(UpdateTagRequest $request, int $id): JsonResponse
    {
        $tag = $this->tagService->updateTag($id, $request->validated());
        return response()->json(new TagResource($tag));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->tagService->deleteTag($id);
        return response()->json(['message' => 'Tag deleted successfully']);
    }

    public function attachToTask(AttachTagsRequest $request, int $taskId): JsonResponse
    {
        $this->tagService->attachTagsToTask($taskId, $request->validated('tag_ids'));
        return response()->json(['message' => 'Tags attached successfully']);
    }

    public function detachFromTask(int $taskId, int $tagId): JsonResponse
    {
        $this->tagService->detachTagFromTask($taskId, $tagId);
        return response()->json(['message' => 'Tag detached successfully']);
    }
}

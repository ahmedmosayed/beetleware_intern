<?php

namespace App\Http\Controllers\Api\V2;

use App\DTOs\CommentCreateDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function __construct(
        private CommentService $commentService
    ) {}

    public function index(int $projectId, int $taskId): JsonResponse
    {
        $comments = $this->commentService->getTaskComments($taskId);
        return response()->json(CommentResource::collection($comments));
    }

    public function store(StoreCommentRequest $request, int $projectId, int $taskId): JsonResponse
    {
        $dto = CommentCreateDTO::fromRequest($request->validated());
        $comment = $this->commentService->createComment($taskId, $dto);
        return response()->json(new CommentResource($comment), 201);
    }

    public function show(int $projectId, int $taskId, int $commentId): JsonResponse
    {
        $comment = $this->commentService->getCommentById($commentId);

        if (!$comment || $comment->task_id != $taskId) {
            return response()->json(['error' => 'Comment not found'], 404);
        }

        return response()->json(new CommentResource($comment));
    }

    public function update(UpdateCommentRequest $request, int $projectId, int $taskId, int $commentId): JsonResponse
    {
        $comment = $this->commentService->updateComment($commentId, $request->validated());
        return response()->json(new CommentResource($comment));
    }

    public function destroy(int $projectId, int $taskId, int $commentId): JsonResponse
    {
        $this->commentService->deleteComment($commentId);
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}

<?php

namespace App\Services;

use App\DTOs\CommentCreateDTO;
use App\Models\Comment;
use App\Models\Task;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CommentService
{
    public function __construct(
        private CommentRepositoryInterface $commentRepository
    ) {}

    public function getTaskComments(int $taskId): Collection
    {
        return $this->commentRepository->getByTask($taskId);
    }

    public function getCommentById(int $id): ?Comment
    {
        return $this->commentRepository->getById($id);
    }

    public function createComment(int $taskId, CommentCreateDTO $dto): Comment
    {
        $data = $dto->toArray();
        $data['task_id'] = $taskId;

        return $this->commentRepository->create($data);
    }

    public function updateComment(int $id, array $data): Comment
    {
        $comment = $this->commentRepository->getById($id);
        $this->authorizeCommentOwner($comment);

        return $this->commentRepository->update($id, $data);
    }

    public function deleteComment(int $id): bool
    {
        $comment = $this->commentRepository->getById($id);
        $this->authorizeCommentOwner($comment);

        return $this->commentRepository->delete($id);
    }

    private function authorizeCommentOwner(Comment $comment): void
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403, 'Only comment owner can modify this comment');
        }
    }
}

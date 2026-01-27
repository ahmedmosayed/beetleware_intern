<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CommentRepository implements CommentRepositoryInterface
{
    public function getByTask(int $taskId): Collection
    {
        return Comment::where('task_id', $taskId)
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getById(int $id): ?Comment
    {
        return Comment::find($id);
    }

    public function create(array $data): Comment
    {
        $data['user_id'] = auth()->id();
        return Comment::create($data);
    }

    public function update(int $id, array $data): Comment
    {
        $comment = Comment::findOrFail($id);
        $comment->update($data);
        return $comment;
    }

    public function delete(int $id): bool
    {
        return Comment::destroy($id) > 0;
    }
}

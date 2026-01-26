<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Comment;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    public function index($projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        $comments = Comment::where('task_id', $taskId)->get();
        return response()->json($comments);
    }

    public function store(Request $request, $projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment = Comment::create([
            'content' => $request->content,
            'task_id' => $taskId,
            'user_id' => auth()->id(),
        ]);

        return response()->json($comment, 201);
    }

    public function show($projectId, $taskId, $commentId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        $comment = Comment::findOrFail($commentId);

        if ($comment->task_id != $taskId) {
            return response()->json(['error' => 'Comment not found in this task'], 404);
        }

        return response()->json($comment);
    }

    public function update(Request $request, $projectId, $taskId, $commentId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        $comment = Comment::findOrFail($commentId);

        if ($comment->task_id != $taskId) {
            return response()->json(['error' => 'Comment not found in this task'], 404);
        }

        if ($comment->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->content = $request->content;
        $comment->save();

        return response()->json($comment);
    }

    public function destroy($projectId, $taskId, $commentId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        $comment = Comment::findOrFail($commentId);

        if ($comment->task_id != $taskId) {
            return response()->json(['error' => 'Comment not found in this task'], 404);
        }

        if ($comment->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->delete();
        return response()->json(['message' => 'Comment deleted']);
    }
}

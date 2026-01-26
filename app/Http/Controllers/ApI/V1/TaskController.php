<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    public function index($projectId)
    {
        $project = Project::findOrFail($projectId);
        $tasks = Task::where('project_id', $projectId)->get();
        return response()->json($tasks);
    }

    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'project_id' => $projectId,
            'assignee_id' => $request->assignee_id,
            'creator_id' => auth()->id(),
            'status' => 'draft',
            'due_date' => $request->due_date,
            'priority' => $request->priority ?? 0,
        ]);

        return response()->json($task, 201);
    }

    public function show($projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        return response()->json($task);
    }

    public function update(Request $request, $projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        if ($task->creator_id !== auth()->id() && $task->assignee_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($task->status === 'archived') {
            return response()->json(['error' => 'Archived tasks cannot be edited'], 422);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:draft,in_progress,done,archived',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer',
        ]);

        if ($request->has('status') && $request->status === 'done') {
            $commentCount = $task->comments()->count();
            if ($commentCount === 0) {
                return response()->json(['error' => 'A task cannot be marked as done unless it has at least one comment'], 422);
            }
        }

        $task->update($request->only(['title', 'description', 'assignee_id', 'status', 'due_date', 'priority']));
        return response()->json($task);
    }

    public function destroy($projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        if ($task->creator_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }

    public function changeStatus(Request $request, $projectId, $taskId)
    {
        Project::findOrFail($projectId);
        $task = Task::findOrFail($taskId);

        if ($task->project_id != $projectId) {
            return response()->json(['error' => 'Task not found in this project'], 404);
        }

        if ($task->creator_id !== auth()->id() && $task->assignee_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:draft,in_progress,done,archived',
        ]);

        $newStatus = $request->status;

        if ($task->status === 'archived') {
            if ($newStatus !== 'in_progress') {
                return response()->json(['error' => 'Archived tasks can only be moved back to in_progress'], 422);
            }
        }

        if ($newStatus === 'done') {
            $commentCount = $task->comments()->count();
            if ($commentCount === 0) {
                return response()->json(['error' => 'A task cannot be marked as done unless it has at least one comment'], 422);
            }
        }

        $task->status = $newStatus;
        $task->save();

        return response()->json($task);
    }
}

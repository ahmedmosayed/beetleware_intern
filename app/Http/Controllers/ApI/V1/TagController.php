<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Tag;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return response()->json($tags);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags',
            'color' => 'nullable|string|max:7',
        ]);

        $tag = Tag::create([
            'name' => $request->name,
            'color' => $request->color,
        ]);

        return response()->json($tag, 201);
    }

    public function show($id)
    {
        $tag = Tag::findOrFail($id);
        return response()->json($tag);
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:tags,name,' . $id,
            'color' => 'nullable|string|max:7',
        ]);

        $tag->update($request->only(['name', 'color']));
        return response()->json($tag);
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();
        return response()->json(['message' => 'Tag deleted']);
    }

    public function attachToTask(Request $request, $taskId)
    {
        $task = Task::findOrFail($taskId);

        if ($task->creator_id !== auth()->id() && $task->assignee_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        $task->tags()->sync($request->tag_ids);

        return response()->json($task->load('tags'));
    }

    public function detachFromTask($taskId, $tagId)
    {
        $task = Task::findOrFail($taskId);

        if ($task->creator_id !== auth()->id() && $task->assignee_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $task->tags()->detach($tagId);

        return response()->json($task->load('tags'));
    }
}

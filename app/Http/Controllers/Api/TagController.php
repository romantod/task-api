<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TagController extends Controller
{
    use AuthorizesRequests;

    public function index(string $taskId)
    {
        $task = Task::findOrFail($taskId);
        $this->authorize('view', $task);
        return response()->json($task->tags);
    }

    public function store(Request $request, string $taskId)
    {
        $task = Task::findOrFail($taskId);
        $this->authorize('update', $task);

        $validated = $request->validate(['name' => 'required|string|max:50']);
        $tag = Tag::firstOrCreate(['name' => $validated['name']]);
        $task->tags()->syncWithoutDetaching([$tag->id]);

        return response()->json(['message' => 'Tag added', 'tag' => $tag], 201);
    }

    public function destroy(string $taskId, string $tagId)
    {
        $task = Task::findOrFail($taskId);
        $this->authorize('update', $task);
        Tag::findOrFail($tagId);
        $task->tags()->detach($tagId);

        return response()->json(null, 204);
    }
}

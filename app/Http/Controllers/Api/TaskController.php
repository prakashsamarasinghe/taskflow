<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request, $projectId)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        $tasks = $project->tasks()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $tasks
        ], 200);
    }

    public function store(Request $request, $projectId)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'assigned_to' => [
                                'nullable',
                                'integer',
                                \Illuminate\Validation\Rule::in([$request->user()->id]),
                            ],
            'priority' => 'required|in:low,medium,high',
            'status' => 'sometimes|in:pending,in_progress,completed',
        ]);

        $validated['status'] = $validated['status'] ?? 'pending';

        $task = $project->tasks()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data' => $task
        ], 201);
    }

    public function update(Request $request, $projectId, $id)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        $task = $project->tasks()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'assigned_to' => [
                                'nullable',
                                'integer',
                                \Illuminate\Validation\Rule::in([$request->user()->id]),
                            ],
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update($validated);
        $task->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'data' => $task
        ], 200);
    }

    public function destroy(Request $request, $projectId, $id)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        $task = $project->tasks()->findOrFail($id);

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.'
        ], 200);
    }
}
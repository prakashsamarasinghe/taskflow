<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Notifications\TaskAssignedNotification;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'files' => 'nullable|array',
            'files.*' => 'file|extensions:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,txt|max:5120',
        ]);

        unset($validated['files']);

        $task = $project->tasks()->create($validated);

        // Upload task attachments
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                
                $path = $file->store('task-attachments', 'public');

                $task->attachments()->create([
                    'user_id' => auth()->id(),
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Send assignment notification
        if ($task->assigned_to) {
            $assignedUser = User::find($task->assigned_to);
            $assignedUser->notify(new TaskAssignedNotification($task));
        }

        // Record activity
        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => 'Created task: ' . $task->title,
        ]);

        $activityLog->subject()->associate($task);
        $activityLog->save();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully.');
    }

    public function edit(Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);

        $task = $project->tasks()->findOrFail($task->id);

        $task->load('comments.user');

        $users = User::orderBy('name')->get();

        return view('tasks.edit', compact('project', 'task', 'users'));
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);
        $task = $project->tasks()->findOrFail($task->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => 'Updated task: ' . $task->title,
        ]);

        $activityLog->subject()->associate($task);
        $activityLog->save();

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);
        $task = $project->tasks()->findOrFail($task->id);

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => 'Deleted task: ' . $task->title,
        ]);

        $activityLog->subject()->associate($task);
        $activityLog->save();

        $task->delete();

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Task deleted successfully.');
    }

    public function updateStatus(Request $request, Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);
        $task = $project->tasks()->findOrFail($task->id);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $oldStatus = $task->status;

        $task->update($validated);

        if ($oldStatus !== $task->status) {
            $activityLog = ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'status_changed',
                'description' => "Changed task '{$task->title}' status from {$oldStatus} to {$task->status}.",
            ]);

            $activityLog->subject()->associate($task);
            $activityLog->save();
        }

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Task status updated successfully.');
    }
}

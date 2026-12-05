<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\ActivityLog;
use App\Notifications\TaskCommentNotification;

class TaskCommentController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $task = Task::whereHas('project', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($taskId);

        $comment = $task->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        $recipients = collect([
            $task->project->user,
            $task->assignedUser,
        ])->filter()
        ->unique('id')
        ->reject(fn($user) => $user->id === auth()->id());

        foreach ($recipients as $user) {
            $user->notify(new TaskCommentNotification($comment));
        }

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'comment_added',
            'description' => 'Added a comment to task: ' . $task->title,
        ]);

        $activityLog->subject()->associate($comment);
        $activityLog->save();

        return back()->with('success', 'Comment added successfully.');
    }

    public function destroy($id)
    {
        $comment = TaskComment::findOrFail($id);

        if ($comment->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'comment_deleted',
            'description' => 'Deleted a comment from task: ' . $comment->task->title,
        ]);

        $activityLog->subject()->associate($comment);
        $activityLog->save();

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Support\Facades\Storage;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $request->validate([
            'file' => 'required|file|extensions:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,txt|max:5120',
        ]);

        $task = Task::whereHas('project', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($taskId);

        $file = $request->file('file');

        $path = $file->store('task-attachments', 'public');

        $task->attachments()->create([
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'File uploaded successfully.');
    }

    public function download($id)
    {
        $attachment = TaskAttachment::whereHas('task.project', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    public function destroy($id)
    {
        $attachment = TaskAttachment::whereHas('task.project', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        Storage::disk('public')->delete($attachment->file_path);

        $attachment->delete();

        return back()->with('success', 'Attachment deleted successfully.');
    }
}
@extends('layouts.app')

@section('title', 'Edit Task - TaskFlow')

@section('content')

{{-- Page Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Edit Task</h2>
        <p class="text-muted mb-0">
            <i class="bi bi-folder2-open me-1"></i>
            {{ $project->name }}
        </p>
    </div>

    <a href="{{ route('projects.show', $project->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Project
    </a>
</div>

<div class="row g-4">

    {{-- Task Details --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Update Task Details
                </h5>
                <p class="text-muted small mb-0">
                    Modify the task information below.
                </p>
            </div>

            <div class="card-body px-4 pb-4">

                <form action="{{ route('projects.tasks.update', [$project->id, $task->id]) }}"
                    method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Task Title <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $task->title) }}"
                            placeholder="Enter task title">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>

                        <textarea name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Enter task description">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Due Date</label>

                            <input type="date" name="due_date"
                                class="form-control @error('due_date') is-invalid @enderror"
                                value="{{ old('due_date', $task->due_date) }}">

                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Assign To</label>

                            <select name="assigned_to" class="form-select">
                                <option value="">Unassigned</option>

                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Priority</label>

                            <select name="priority" class="form-select">
                                <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Status</label>

                            <select name="status" class="form-select">
                                <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('projects.show', $project->id) }}"
                            class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Update Task
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Attachments --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-paperclip text-primary me-2"></i>
                    Task Attachments
                </h5>
                <p class="text-muted small mb-0">
                    Upload and manage task files.
                </p>
            </div>

            <div class="card-body px-4">

                <form action="{{ route('tasks.attachments.store', $task->id) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Choose File</label>

                        <input type="file" name="file"
                            class="form-control @error('file') is-invalid @enderror">

                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            PDF, Word, Excel, images and TXT. Maximum 5 MB.
                        </small>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-upload me-1"></i> Upload File
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <h6 class="fw-bold mb-3">
                    Uploaded Files ({{ $task->attachments->count() }})
                </h6>

                @forelse($task->attachments as $attachment)

                    <div class="d-flex flex-wrap justify-content-between align-items-center border rounded-3 p-3 mb-2 gap-3">

                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                                <i class="bi bi-file-earmark fs-4"></i>
                            </div>

                            <div>
                                <div class="fw-semibold">{{ $attachment->original_name }}</div>
                                <small class="text-muted">
                                    {{ number_format($attachment->file_size / 1024, 1) }} KB
                                    · {{ $attachment->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('tasks.attachments.download', $attachment->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i> Download
                            </a>

                            <form action="{{ route('tasks.attachments.destroy', $attachment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this attachment?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>

                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-file-earmark-x fs-2"></i>
                        <p class="mb-0 mt-2">No attachments uploaded yet.</p>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- Add Comment --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-chat-left-text text-primary me-2"></i>
                    Task Comments
                </h5>
                <p class="text-muted small mb-0">
                    Share updates and discuss this task.
                </p>
            </div>

            <div class="card-body px-4">

                <form action="{{ route('tasks.comments.store', $task->id) }}"
                    method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Write a Comment</label>

                        <textarea name="comment" rows="3"
                            class="form-control @error('comment') is-invalid @enderror"
                            placeholder="Write your comment...">{{ old('comment') }}</textarea>

                        @error('comment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Add Comment
                        </button>
                    </div>
                </form>

            </div>
        </div>

        {{-- Previous Comments --}}
        <div class="mt-4">
            <h5 class="fw-bold mb-3">
                Previous Comments ({{ $task->comments->count() }})
            </h5>

            @forelse($task->comments as $comment)

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-4">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="fw-semibold">
                                <i class="bi bi-person-circle text-primary me-1"></i>
                                {{ $comment->user->name }}
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted">
                                    {{ $comment->created_at->format('d M Y, h:i A') }}
                                </small>

                                @if($comment->user_id === auth()->id())
                                    <form action="{{ route('tasks.comments.destroy', $comment->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <p class="mb-0 mt-3">{{ $comment->comment }}</p>

                    </div>
                </div>

            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-chat-square fs-2"></i>
                    <p class="mb-0 mt-2">No comments yet.</p>
                </div>
            @endforelse
        </div>

    </div>

</div>

@endsection
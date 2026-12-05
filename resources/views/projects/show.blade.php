@extends('layouts.app')

@section('title', $project->name . ' - TaskFlow')

@section('content')

{{-- Project Header --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-primary small fw-semibold mb-2">
                    <i class="bi bi-folder2-open me-1"></i> PROJECT DETAILS
                </div>
                <h2 class="fw-bold mb-2">{{ $project->name }}</h2>
                <p class="text-muted mb-0">
                    {{ $project->description ?: 'Manage and track tasks for this project.' }}
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('projects.edit', $project->id) }}"
                    class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Project
                </a>

                <a href="{{ route('projects.index') }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <hr>

        <div class="d-flex flex-wrap gap-4 text-muted small">
            <span>
                <i class="bi bi-calendar3 me-1"></i>
                Created: {{ $project->created_at->format('d M Y') }}
            </span>
            <span>
                <i class="bi bi-list-task me-1"></i>
                {{ $tasks->total() }} Tasks
            </span>
        </div>
    </div>
</div>



{{-- Create Task --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="fw-bold mb-1">
            <i class="bi bi-plus-circle text-primary me-2"></i>Create New Task
        </h5>
        <p class="text-muted small mb-0">Add a task to this project.</p>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('projects.tasks.store', $project) }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Task Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter task title"
                        value="{{ old('title') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Due Date</label>
                    <input type="date" name="due_date"
                        class="form-control @error('due_date') is-invalid @enderror"
                        value="{{ old('due_date') }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Enter task description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Assign To</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Attachments</label>
                    <input type="file" name="files[]" multiple class="form-control">
                    <small class="text-muted">
                        Multiple files allowed. Maximum 5 MB per file.
                    </small>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-plus-lg me-1"></i>Create Task
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Task List --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Project Tasks</h5>
                <p class="text-muted small mb-0">View, filter and manage your tasks.</p>
            </div>

            <span class="badge bg-primary rounded-pill px-3 py-2">
                {{ $tasks->total() }} Tasks
            </span>
        </div>

        {{-- Search and Filters --}}
        <div class="row g-2 mt-3">
            <div class="col-lg-5">
                <form method="GET" action="{{ route('projects.show', $project->id) }}"
                    class="d-flex gap-2">
                    <input type="text" name="search" class="form-control"
                        placeholder="Search task title..."
                        value="{{ request('search') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="priority" value="{{ request('priority') }}">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <div class="col-lg-3">
                <form method="GET" action="{{ route('projects.show', $project->id) }}">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="priority" value="{{ request('priority') }}">
                </form>
            </div>

            <div class="col-lg-3">
                <form method="GET" action="{{ route('projects.show', $project->id) }}">
                    <select name="priority" class="form-select" onchange="this.form.submit()">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                </form>
            </div>

            <div class="col-lg-1">
                <a href="{{ route('projects.show', $project->id) }}"
                    class="btn btn-outline-secondary w-100" title="Clear filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        @if($tasks->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Due Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th class="pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($tasks as $task)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $tasks->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    @if($task->description)
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($task->description, 60) }}
                                        </small>
                                    @endif
                                </td>

                                <td>{{ $task->assignedUser?->name ?? 'Unassigned' }}</td>

                                <td>
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    @if($task->priority == 'high')
                                        <span class="badge bg-danger">High</span>
                                    @elseif($task->priority == 'medium')
                                        <span class="badge bg-warning text-dark">Medium</span>
                                    @else
                                        <span class="badge bg-success">Low</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('projects.tasks.status', [$project->id, $task->id]) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </form>
                                </td>

                                <td class="pe-4">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('projects.tasks.edit', [$project->id, $task->id]) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('projects.tasks.destroy', [$project->id, $task->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $tasks->links() }}
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-clipboard-plus display-4 text-muted"></i>
                <h6 class="fw-bold mt-3">No Tasks Found</h6>
                <p class="text-muted mb-0">
                    Try changing your filters or create a new task above.
                </p>
            </div>

        @endif
    </div>
</div>

@endsection
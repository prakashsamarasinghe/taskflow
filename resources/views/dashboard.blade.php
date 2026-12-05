@extends('layouts.app')

@section('title', 'Dashboard - TaskFlow')

@section('content')

{{-- Dashboard Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">TaskFlow Dashboard</h2>
        <p class="text-muted mb-0">Welcome back! Here's your project overview.</p>
    </div>

    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Project
    </a>
</div>

{{-- Statistics Cards --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">TOTAL PROJECTS</span>
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                        <i class="bi bi-folder2-open fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $totalProjects }}</h2>
                <a href="{{ route('projects.index') }}" class="small text-decoration-none">
                    View projects <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">TOTAL TASKS</span>
                    <span class="rounded-3 bg-info bg-opacity-10 text-info p-2">
                        <i class="bi bi-list-task fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $totalTasks }}</h2>
                <span class="small text-muted">Across your projects</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">PENDING</span>
                    <span class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                        <i class="bi bi-clock-history fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold text-warning mb-0">{{ $pendingTasks }}</h2>
                <span class="small text-muted">Awaiting work</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">IN PROGRESS</span>
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                        <i class="bi bi-arrow-repeat fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold text-primary mb-0">{{ $inProgressTasks }}</h2>
                <span class="small text-muted">Currently working</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold small">COMPLETED</span>
                    <span class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                        <i class="bi bi-check-circle fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold text-success mb-0">{{ $completedTasks }}</h2>
                <span class="small text-muted">Successfully completed</span>
            </div>
        </div>
    </div>

</div>

{{-- Task Progress --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Overall Task Progress</h5>

            <span class="fw-bold text-success">
                {{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%
            </span>
        </div>

        <div class="progress" style="height: 12px;">
            <div class="progress-bar bg-success"
                role="progressbar"
                style="width: {{ $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0 }}%">
            </div>
        </div>

        <small class="text-muted mt-2 d-block">
            {{ $completedTasks }} of {{ $totalTasks }} tasks completed
        </small>
    </div>
</div>

{{-- Recent Tasks --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-0 p-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Recent Tasks</h5>
                <p class="text-muted small mb-0">Your latest task activities.</p>
            </div>

            <a href="{{ route('projects.index') }}"
                class="btn btn-sm btn-outline-primary">
                View Projects <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="card-body p-0">

        @if($recentTasks->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Task</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentTasks as $task)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-semibold">{{ $task->title }}</span>
                                </td>

                                <td>{{ $task->project->name }}</td>

                                <td>
                                    @if($task->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($task->status === 'in_progress')
                                        <span class="badge bg-primary">In Progress</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-clipboard-check display-4 text-muted"></i>
                <h6 class="fw-bold mt-3">No Tasks Yet</h6>
                <p class="text-muted">Create a project and add your first task.</p>

                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    Create Project
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
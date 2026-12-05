@extends('layouts.app')

@section('title', 'My Projects - TaskFlow')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">My Projects</h2>
        <p class="text-muted mb-0">Manage and track all your projects in one place.</p>
    </div>

    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-3 mt-md-0">
        <i class="bi bi-plus-lg"></i> New Project
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($projects->count() > 0)

    <div class="row g-4">

        @foreach($projects as $project)

            <div class="col-sm-6 col-lg-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                                <i class="bi bi-folder2-open fs-4"></i>
                            </div>

                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2">
                            {{ $project->name }}
                        </h5>

                        <p class="text-muted small mb-3">
                            {{ $project->description ?: 'No description available.' }}
                        </p>

                        <div class="border-top pt-3 mb-3">
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                Created {{ $project->created_at->format('d M Y') }}
                            </small>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('projects.show', $project->id) }}"
                                class="btn btn-primary btn-sm flex-grow-1">
                                Open Project & Tasks
                            </a>

                            <a href="{{ route('projects.edit', $project->id) }}"
                                class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('projects.destroy', $project->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this project?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>

@else

    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <i class="bi bi-folder-plus display-3 text-muted"></i>
            <h5 class="fw-bold mt-3">No Projects Yet</h5>
            <p class="text-muted">Create your first project to start managing your tasks.</p>

            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                + Create Your First Project
            </a>
        </div>
    </div>

@endif

@endsection
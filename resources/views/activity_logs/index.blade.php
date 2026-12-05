@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Activity History</h3>

    @forelse($activities as $activity)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <strong>{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</strong>
                    <small class="text-muted">{{ $activity->created_at->format('Y-m-d H:i') }}</small>
                </div>

                <p class="mb-0 mt-2">{{ $activity->description }}</p>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            No activity history found.
        </div>
    @endforelse

    <div class="mt-3">
        {{ $activities->links() }}
    </div>
</div>
@endsection

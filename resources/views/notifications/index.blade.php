@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Notifications</h3>

        @if(auth()->user()->unreadNotifications->count() > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary btn-sm">
                    Mark All as Read
                </button>
            </form>
        @endif
    </div>

    @forelse($notifications as $notification)
        <div class="card mb-3 {{ $notification->read_at ? '' : 'border-primary' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <p class="mb-1">
                        {{ $notification->data['message'] ?? 'New notification' }}
                    </p>

                    @if(!$notification->read_at)
                        <span class="badge bg-primary">Unread</span>
                    @else
                        <span class="badge bg-secondary">Read</span>
                    @endif
                </div>

                <small class="text-muted">
                    {{ $notification->created_at->format('Y-m-d H:i') }}
                </small>

                @if(!$notification->read_at)
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="mt-2">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            Mark as Read
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            No notifications found.
        </div>
    @endforelse

    {{ $notifications->links() }}
</div>
@endsection
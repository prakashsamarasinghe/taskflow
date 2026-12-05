@extends('layouts.app')

@section('title', 'Manage Users - TaskFlow')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="mb-4">
    <h2>Manage Users</h2>
    <p class="text-muted">View all registered TaskFlow users.</p>
</div>

@if($users->count() > 0)

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('users.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name or email..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">Search</button>

                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">User</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.updateRole', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="d-flex gap-2">
                                            <select name="role" class="form-select form-select-sm">
                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>

                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <span class="text-muted">Current Account</span>
                                @endif
                            </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

@else

    <div class="alert alert-info">
        No users found.
    </div>

@endif

@endsection

@extends('layouts.admin')

@section('title', 'User Management')
@section('page_heading', 'User Management')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

    <div>
        <h4 class="fw-bold mb-1">User Accounts</h4>
        <p class="text-muted mb-0">
            Manage system users and their access roles.
        </p>
    </div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('users.create'))
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            + Create User
        </a>
    @endif

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card stat-card">

    <div class="card-body">

        <form method="GET" action="{{ route('admin.users.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All accounts</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">
                    Search
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td class="fw-semibold">
                                {{ $user->name }}
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @forelse($user->roles as $role)
                                    <span class="badge bg-primary">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">No role</span>
                                @endforelse
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>

                                    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('users.edit'))
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>
                                    @endif

                                    @if($user->is_active && (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('users.deactivate')))
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Deactivate this user account?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No user accounts found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $users->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
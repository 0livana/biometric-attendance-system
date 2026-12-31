@extends('layouts.admin')

@section('title', 'User Details')
@section('page_heading', 'User Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
        <p class="text-muted mb-0">Account information and assigned roles.</p>
    </div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('users.edit'))
        <a href="{{ route('admin.users.edit', $user) }}"
           class="btn btn-primary">
            Edit User
        </a>
    @endif
</div>

<div class="card stat-card">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">Account Information</h5>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="text-muted small">Full Name</div>
                <div class="fw-semibold">{{ $user->name }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Email Address</div>
                <div class="fw-semibold">{{ $user->email }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Account Status</div>

                @if($user->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Last Login</div>
                <div class="fw-semibold">
                    {{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never logged in' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Account Created</div>
                <div class="fw-semibold">
                    {{ $user->created_at->format('d M Y, h:i A') }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Assigned Roles</div>

                @forelse($user->roles as $role)
                    <span class="badge bg-primary me-1">
                        {{ $role->name }}
                    </span>
                @empty
                    <span class="text-muted">No role assigned</span>
                @endforelse
            </div>

        </div>

        <hr class="my-4">

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-outline-secondary">
            Back to Users
        </a>

    </div>
</div>

@endsection
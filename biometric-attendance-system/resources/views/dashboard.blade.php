@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard Overview')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">
        Welcome, {{ auth()->user()->name }}
    </h4>

    <p class="text-muted mb-0">
        Here is an overview of the biometric attendance system.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body p-4">
                <div class="text-muted small">Registered Users</div>
                <h3 class="fw-bold mt-2">{{ \App\Models\User::count() }}</h3>
                <small class="text-muted">System accounts</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body p-4">
                <div class="text-muted small">Active Accounts</div>
                <h3 class="fw-bold mt-2">
                    {{ \App\Models\User::where('is_active', true)->count() }}
                </h3>
                <small class="text-muted">Currently enabled accounts</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body p-4">
                <div class="text-muted small">System Roles</div>
                <h3 class="fw-bold mt-2">{{ \App\Models\Role::count() }}</h3>
                <small class="text-muted">Configured access roles</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body p-4">
                <div class="text-muted small">Permissions</div>
                <h3 class="fw-bold mt-2">
                    {{ \App\Models\Permission::count() }}
                </h3>
                <small class="text-muted">Defined system permissions</small>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-lg-8">

        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">System Overview</h5>

                <p class="text-muted">
                    The DOU Biometric Attendance System provides a central
                    platform for managing user accounts, academic activities,
                    portable attendance devices and attendance records.
                </p>

                <div class="alert alert-info mb-0">
                    <strong>Development status:</strong>
                    The application foundation and access-control structure
                    are being implemented.
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Your Account</h5>

                <p class="mb-2">
                    <strong>Name:</strong>
                    {{ auth()->user()->name }}
                </p>

                <p class="mb-2">
                    <strong>Email:</strong>
                    {{ auth()->user()->email }}
                </p>

                <p class="mb-0">
                    <strong>Status:</strong>
                    <span class="badge bg-success">Active</span>
                </p>

                <hr>

                <div class="small text-muted">
                    Assigned roles
                </div>

                @foreach(auth()->user()->roles as $role)
                    <span class="badge bg-primary me-1 mt-2">
                        {{ $role->name }}
                    </span>
                @endforeach

            </div>
        </div>

    </div>

</div>

@endsection
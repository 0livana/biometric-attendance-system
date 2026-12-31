@extends('layouts.admin')

@section('title', 'Create User')
@section('page_heading', 'Create User')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Create New User</h4>
    <p class="text-muted">Register a new system account and assign an access role.</p>
</div>

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        minlength="12"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        minlength="12"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Assigned Role</label>
                    <select name="role_id" class="form-select" required>
                        <option value="">Select role</option>

                        @foreach($roles as $role)
                            @if($role->slug !== 'super-admin' || auth()->user()->hasRole('super-admin'))
                                <option
                                    value="{{ $role->id }}"
                                    @selected(old('role_id') == $role->id)
                                >
                                    {{ $role->name }}
                                </option>
                            @endif
                        @endforeach

                    </select>
                    @error('role_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Account Status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" @selected(old('is_active', '1') == '1')>
                            Active
                        </option>
                        <option value="0" @selected(old('is_active') === '0')>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Create Account
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
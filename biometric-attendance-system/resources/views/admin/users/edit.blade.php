@extends('layouts.admin')

@section('title', 'Edit User')
@section('page_heading', 'Edit User')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Edit User Account</h4>
    <p class="text-muted">
        Update {{ $user->name }}'s account information.
    </p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        minlength="12"
                        placeholder="Leave blank to keep existing password"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        minlength="12"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Assigned Role</label>

                    <select name="role_id" class="form-select" required>

                        @foreach($roles as $role)
                            @if($role->slug !== 'super-admin' || auth()->user()->hasRole('super-admin'))
                                <option
                                    value="{{ $role->id }}"
                                    @selected(old('role_id', $user->roles->first()?->id) == $role->id)
                                >
                                    {{ $role->name }}
                                </option>
                            @endif
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Account Status</label>

                    <select name="is_active" class="form-select" required>
                        <option value="1"
                            @selected(old('is_active', (int) $user->is_active) == 1)>
                            Active
                        </option>

                        <option value="0"
                            @selected(old('is_active', (int) $user->is_active) == 0)>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Save Changes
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
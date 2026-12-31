
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Lecturer Profiles</h3>
            <p class="text-muted mb-0">Manage lecturer staff records.</p>
        </div>

        @if(auth()->user()->hasPermission('lecturer-profiles.manage') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.lecturers.create') }}" class="btn btn-primary">
                Add Lecturer Profile
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-5">
                    <input name="search" class="form-control"
                           placeholder="Search lecturer, email or staff number"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select name="department_id" class="form-select">
                        <option value="">All departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(request('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <button class="btn btn-dark w-100">Go</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Staff Number</th>
                            <th>Lecturer</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($lecturers as $lecturer)
                            <tr>
                                <td class="fw-semibold">{{ $lecturer->staff_number }}</td>
                                <td>
                                    {{ $lecturer->user->name }}
                                    <div class="small text-muted">{{ $lecturer->user->email }}</div>
                                </td>
                                <td>{{ $lecturer->department->name }}</td>
                                <td>{{ $lecturer->designation ?? 'Not specified' }}</td>
                                <td>
                                    <span class="badge bg-{{ $lecturer->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($lecturer->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(auth()->user()->hasPermission('lecturer-profiles.manage') ||
                                        auth()->user()->hasRole('super-admin'))
                                        <a href="{{ route('admin.lecturers.edit', $lecturer) }}"
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No lecturer profiles found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $lecturers->links() }}
        </div>
    </div>
</div>
@endsection

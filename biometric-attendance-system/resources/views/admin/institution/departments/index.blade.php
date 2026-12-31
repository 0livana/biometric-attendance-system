@extends('layouts.admin')

@section('title', 'Departments')
@section('page_heading', 'Department Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Departments</h4>
        <p class="text-muted mb-0">Manage university departments.</p>
    </div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('departments.create'))
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
            + Add Department
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-8">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search department, code or faculty..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Search</button>
                <a href="{{ route('admin.departments.index') }}"
                   class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Department</th>
                        <th>Code</th>
                        <th>Faculty</th>
                        <th>Programmes</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($departments as $department)
                        <tr>
                            <td class="fw-semibold">{{ $department->name }}</td>
                            <td>{{ $department->code }}</td>
                            <td>{{ $department->faculty->name }}</td>
                            <td>{{ $department->programmes_count }}</td>

                            <td>
                                @if($department->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('departments.edit'))
                                    <a href="{{ route('admin.departments.edit', $department) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                @else
                                    <span class="text-muted">View only</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No departments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $departments->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection

@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Course Offerings</h3>
            <p class="text-muted mb-0">Manage courses scheduled for each semester.</p>
        </div>

        @if(auth()->user()->hasPermission('offerings.manage') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.offerings.create') }}" class="btn btn-primary">
                Create Offering
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-4">

                <div class="col-lg-3 col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search course or code"
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-6">
                    <select name="semester_id" class="form-select">
                        <option value="">All semesters</option>
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}"
                                @selected(request('semester_id') == $semester->id)>
                                {{ $semester->academicSession->name }} — {{ $semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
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

                <div class="col-lg-2 col-md-6">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['planned', 'active', 'closed'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-1">
                    <button class="btn btn-dark w-100">Go</button>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Delivery Department</th>
                            <th>Section</th>
                            <th>Capacity</th>
                            <th>Eligible Programmes</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($offerings as $offering)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $offering->course->code }}</div>
                                    <small class="text-muted">{{ $offering->course->title }}</small>
                                </td>

                                <td>
                                    {{ $offering->semester->academicSession->name }}
                                    <br>
                                    <small class="text-muted">{{ $offering->semester->name }}</small>
                                </td>

                                <td>{{ $offering->department->name }}</td>
                                <td>{{ $offering->section }}</td>
                                <td>{{ $offering->capacity ?? 'Not specified' }}</td>

                                <td>
                                    @foreach($offering->programmes as $programme)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $programme->code }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    @php
                                        $badge = match($offering->status) {
                                            'active' => 'success',
                                            'closed' => 'secondary',
                                            default => 'warning',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($offering->status) }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    @if(auth()->user()->hasPermission('offerings.manage') ||
                                        auth()->user()->hasRole('super-admin'))
                                        <a href="{{ route('admin.offerings.edit', $offering) }}"
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No course offerings found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $offerings->links() }}
        </div>
    </div>
</div>
@endsection

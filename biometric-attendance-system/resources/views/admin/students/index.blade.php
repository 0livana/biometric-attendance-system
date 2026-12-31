
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Student Profiles</h3>
            <p class="text-muted mb-0">Manage student academic records.</p>
        </div>

        @if(auth()->user()->hasPermission('student-profiles.manage') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                Add Student Profile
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
                           placeholder="Search name, email or matric number"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select name="programme_id" class="form-select">
                        <option value="">All programmes</option>
                        @foreach($programmes as $programme)
                            <option value="{{ $programme->id }}"
                                @selected(request('programme_id') == $programme->id)>
                                {{ $programme->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['active', 'suspended', 'graduated'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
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
                            <th>Matric Number</th>
                            <th>Student</th>
                            <th>Programme</th>
                            <th>Level</th>
                            <th>Admission Year</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="fw-semibold">{{ $student->matric_number }}</td>
                                <td>
                                    {{ $student->user->name }}
                                    <div class="small text-muted">{{ $student->user->email }}</div>
                                </td>
                                <td>{{ $student->programme->name }}</td>
                                <td>{{ $student->academicLevel->name }}</td>
                                <td>{{ $student->admission_year }}</td>
                                <td>
                                    <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(auth()->user()->hasPermission('student-profiles.manage') ||
                                        auth()->user()->hasRole('super-admin'))
                                        <a href="{{ route('admin.students.edit', $student) }}"
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No student profiles found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection


@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Course Catalogue</h3>
            <p class="text-muted mb-0">Manage courses offered by university departments.</p>
        </div>

        @if(auth()->user()->hasPermission('courses.create') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                Add Course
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
                           placeholder="Search course title or code"
                           value="{{ request('search') }}">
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
                    <select name="academic_level_id" class="form-select">
                        <option value="">All levels</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}"
                                @selected(request('academic_level_id') == $level->id)>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <button class="btn btn-dark">Filter</button>
                    <a href="{{ route('admin.courses.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Department</th>
                            <th>Academic Level</th>
                            <th>Credit Units</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td class="fw-semibold">{{ $course->code }}</td>
                                <td>{{ $course->title }}</td>
                                <td>{{ $course->department->name }}</td>
                                <td>{{ $course->academicLevel->name }}</td>
                                <td>{{ $course->credit_units }}</td>
                                <td>
                                    <span class="badge bg-{{ $course->is_active ? 'success' : 'secondary' }}">
                                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if(auth()->user()->hasPermission('courses.edit') ||
                                        auth()->user()->hasRole('super-admin'))
                                        <a href="{{ route('admin.courses.edit', $course) }}"
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $courses->links() }}
        </div>
    </div>
</div>
@endsection

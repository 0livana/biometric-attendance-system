
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Lecturer Assignments</h3>
            <p class="text-muted mb-0">Manage lecturers assigned to course offerings.</p>
        </div>

        @if(auth()->user()->hasPermission('lecturer-assignments.manage') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.lecturer-assignments.create') }}"
               class="btn btn-primary">
                Assign Lecturer
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Department</th>
                            <th>Assigned Lecturers</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($offerings as $offering)
                            <tr>
                                <td>
                                    <strong>{{ $offering->course->code }}</strong>
                                    <div class="small text-muted">
                                        {{ $offering->course->title }}
                                    </div>
                                </td>

                                <td>
                                    {{ $offering->semester->academicSession->name }}
                                    <div class="small text-muted">
                                        {{ $offering->semester->name }}
                                    </div>
                                </td>

                                <td>{{ $offering->department->name }}</td>

                                <td>
                                    @forelse($offering->lecturers as $lecturer)
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span>
                                                {{ $lecturer->user->name }}
                                                <small class="text-muted">
                                                    ({{ $lecturer->staff_number }})
                                                </small>
                                            </span>

                                            <form method="POST"
                                                  action="{{ route('admin.lecturer-assignments.destroy', [$offering, $lecturer]) }}"
                                                  onsubmit="return confirm('Remove this lecturer from the offering?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    @empty
                                        <span class="text-muted">No lecturer assigned</span>
                                    @endforelse
                                </td>

                                <td>
                                    <span class="badge bg-{{ $offering->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($offering->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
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

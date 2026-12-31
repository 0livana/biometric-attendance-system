
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Course Registrations</h3>
            <p class="text-muted mb-0">Manage students registered for course offerings.</p>
        </div>

        @if(auth()->user()->hasPermission('registrations.manage') ||
            auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary">
                Register Student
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
                           placeholder="Search student or matric number"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select name="course_offering_id" class="form-select">
                        <option value="">All course offerings</option>
                        @foreach($offerings as $offering)
                            <option value="{{ $offering->id }}"
                                @selected(request('course_offering_id') == $offering->id)>
                                {{ $offering->course->code }} —
                                {{ $offering->semester->academicSession->name }}
                                {{ $offering->semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['registered', 'dropped', 'completed'] as $status)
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
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td>{{ $registration->student->matric_number }}</td>
                                <td>{{ $registration->student->user->name }}</td>
                                <td>
                                    {{ $registration->courseOffering->course->code }}
                                    <div class="small text-muted">
                                        {{ $registration->courseOffering->course->title }}
                                    </div>
                                </td>
                                <td>
                                    {{ $registration->courseOffering->semester->academicSession->name }}
                                    <div class="small text-muted">
                                        {{ $registration->courseOffering->semester->name }}
                                    </div>
                                </td>
                                <td>
                                    {{ $registration->registered_at?->format('d M Y') ?? '—' }}
                                </td>
                                <td>
                                    @php
                                        $badge = match($registration->status) {
                                            'registered' => 'success',
                                            'completed' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(auth()->user()->hasPermission('registrations.manage') ||
                                        auth()->user()->hasRole('super-admin'))
                                        <form method="POST"
                                              action="{{ route('admin.registrations.status', $registration) }}"
                                              class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status" class="form-select form-select-sm">
                                                @foreach(['registered', 'dropped', 'completed'] as $status)
                                                    <option value="{{ $status }}"
                                                        @selected($registration->status === $status)>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button class="btn btn-sm btn-outline-primary">
                                                Save
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No course registrations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $registrations->links() }}
        </div>
    </div>
</div>
@endsection

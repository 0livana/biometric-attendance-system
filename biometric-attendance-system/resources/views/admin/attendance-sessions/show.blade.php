
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">{{ $attendanceSession->title }}</h3>
            <p class="text-muted mb-0">
                {{ $attendanceSession->courseOffering->course->code }}
                — {{ $attendanceSession->courseOffering->course->title }}
            </p>
        </div>

        <a href="{{ route('admin.attendance-sessions.index') }}"
           class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Eligible Students</div>
                    <h3>{{ $attendanceSession->eligible_count }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Present</div>
                    <h3 class="text-success">
                        {{ $attendanceSession->present_count }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Session Date</div>
                    <h5>{{ $attendanceSession->session_date->format('d M Y') }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Session Status</div>
                    <h5>{{ ucfirst($attendanceSession->status) }}</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5>Session Information</h5>

            <div class="row mt-3">
                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Academic Session</div>
                    {{ $attendanceSession->courseOffering->semester->academicSession->name }}
                </div>

                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Semester</div>
                    {{ $attendanceSession->courseOffering->semester->name }}
                </div>

                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Section</div>
                    {{ $attendanceSession->courseOffering->section }}
                </div>

                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Opens</div>
                    {{ $attendanceSession->scheduled_open_at->format('d M Y, h:i A') }}
                </div>

                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Closes</div>
                    {{ $attendanceSession->scheduled_close_at->format('d M Y, h:i A') }}
                </div>

                <div class="col-md-4 mb-3">
                    <div class="text-muted small">Created By</div>
                    {{ $attendanceSession->creator->name }}
                </div>
            </div>

            @if($attendanceSession->description)
                <hr>
                <div class="text-muted small">Description</div>
                {{ $attendanceSession->description }}
            @endif

            @if(in_array($attendanceSession->status, ['scheduled', 'open']))
                <hr>

                <form method="POST"
                      action="{{ route('admin.attendance-sessions.cancel', $attendanceSession) }}"
                      onsubmit="return confirm('Are you sure you want to cancel this session?')">
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-outline-danger">
                        Cancel Session
                    </button>
                </form>
            @endif

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Attendance Records</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Matric Number</th>
                            <th>Student</th>
                            <th>Captured At</th>
                            <th>Received At</th>
                            <th>Verification</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($attendanceSession->attendanceRecords as $record)
                            <tr>
                                <td>{{ $record->student->matric_number }}</td>
                                <td>{{ $record->student->user->name }}</td>
                                <td>{{ $record->captured_at->format('d M Y, h:i:s A') }}</td>
                                <td>{{ $record->received_at->format('d M Y, h:i:s A') }}</td>
                                <td>{{ ucfirst($record->verification_method) }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($record->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No attendance records have been synchronised.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection

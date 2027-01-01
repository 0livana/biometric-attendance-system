
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-1">Create Attendance Session</h3>
    <p class="text-muted mb-4">
        Schedule attendance for one of your assigned course offerings.
    </p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if($offerings->isEmpty())
                <div class="alert alert-warning">
                    You do not currently have an eligible course offering assigned to you.
                </div>
            @else
                <form method="POST" action="{{ route('admin.attendance-sessions.store') }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label">Course Offering</label>

                            <select name="course_offering_id" class="form-select" required>
                                <option value="">Select course offering</option>

                                @foreach($offerings as $offering)
                                    <option value="{{ $offering->id }}"
                                        @selected(old('course_offering_id') == $offering->id)>
                                        {{ $offering->course->code }} —
                                        {{ $offering->course->title }} —
                                        {{ $offering->semester->academicSession->name }}
                                        {{ $offering->semester->name }}
                                        (Section {{ $offering->section }})
                                    </option>
                                @endforeach
                            </select>

                            @error('course_offering_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Session Title</label>

                            <input name="title" class="form-control"
                                   placeholder="Example: CSC 401 Lecture Attendance"
                                   value="{{ old('title') }}" required>

                            @error('title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Session Date</label>

                            <input type="date" name="session_date"
                                   class="form-control"
                                   value="{{ old('session_date') }}" required>

                            @error('session_date')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Attendance Opening Time</label>

                            <input type="datetime-local"
                                   name="scheduled_open_at"
                                   class="form-control"
                                   value="{{ old('scheduled_open_at') }}"
                                   required>

                            @error('scheduled_open_at')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Attendance Closing Time</label>

                            <input type="datetime-local"
                                   name="scheduled_close_at"
                                   class="form-control"
                                   value="{{ old('scheduled_close_at') }}"
                                   required>

                            @error('scheduled_close_at')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description (Optional)</label>

                            <textarea name="description" rows="3"
                                      class="form-control"
                                      placeholder="Additional session information">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="alert alert-info mt-4">
                        The session will open and close automatically according
                        to the scheduled times. Only registered students will be
                        eligible to record attendance.
                    </div>

                    <button class="btn btn-primary">Schedule Attendance</button>

                    <a href="{{ route('admin.attendance-sessions.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection


@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-1">Register Student for Course</h3>
    <p class="text-muted mb-4">Select a student and an eligible course offering.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.registrations.store') }}">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Student</label>
                        <select name="student_profile_id"
                                class="form-select @error('student_profile_id') is-invalid @enderror"
                                required>
                            <option value="">Select student</option>

                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    @selected(old('student_profile_id') == $student->id)>
                                    {{ $student->matric_number }} —
                                    {{ $student->user->name }} —
                                    {{ $student->programme->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_profile_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Course Offering</label>
                        <select name="course_offering_id"
                                class="form-select @error('course_offering_id') is-invalid @enderror"
                                required>
                            <option value="">Select course offering</option>

                            @foreach($offerings as $offering)
                                <option value="{{ $offering->id }}"
                                    @selected(old('course_offering_id') == $offering->id)>
                                    {{ $offering->course->code }} —
                                    {{ $offering->course->title }} —
                                    {{ $offering->semester->academicSession->name }}
                                    {{ $offering->semester->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('course_offering_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mt-4">
                    The system will verify programme eligibility, student status,
                    course status and available capacity before registration.
                </div>

                <button class="btn btn-primary">Complete Registration</button>

                <a href="{{ route('admin.registrations.index') }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection

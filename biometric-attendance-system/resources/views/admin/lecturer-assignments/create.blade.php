
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-1">Assign Lecturer</h3>
    <p class="text-muted mb-4">Assign one or more lecturers to a course offering.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.lecturer-assignments.store') }}">
                @csrf

                <div class="mb-3">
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

                <div class="mb-3">
                    <label class="form-label">Lecturers</label>

                    <select name="lecturer_profile_ids[]"
                            class="form-select @error('lecturer_profile_ids') is-invalid @enderror"
                            multiple
                            size="8"
                            required>

                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}"
                                @selected(in_array(
                                    $lecturer->id,
                                    old('lecturer_profile_ids', [])
                                ))>
                                {{ $lecturer->staff_number }} —
                                {{ $lecturer->user->name }} —
                                {{ $lecturer->department->name }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Hold Command on Mac to select multiple lecturers.
                    </small>

                    @error('lecturer_profile_ids')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    @error('lecturer_profile_ids.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Save Assignment</button>

                <a href="{{ route('admin.lecturer-assignments.index') }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>
        </div>
    </div>
</div>
@endsection


<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Course</label>
        <select name="course_id"
                class="form-select @error('course_id') is-invalid @enderror" required>
            <option value="">Select course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}"
                    @selected(old('course_id', $offering?->course_id) == $course->id)>
                    {{ $course->code }} — {{ $course->title }}
                </option>
            @endforeach
        </select>
        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Semester</label>
        <select name="semester_id"
                class="form-select @error('semester_id') is-invalid @enderror" required>
            <option value="">Select semester</option>
            @foreach($semesters as $semester)
                <option value="{{ $semester->id }}"
                    @selected(old('semester_id', $offering?->semester_id) == $semester->id)>
                    {{ $semester->academicSession->name }} — {{ $semester->name }}
                </option>
            @endforeach
        </select>
        @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Delivery Department</label>
        <select name="department_id"
                class="form-select @error('department_id') is-invalid @enderror" required>
            <option value="">Select delivery department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $offering?->department_id) == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Section</label>
        <input type="text" name="section" maxlength="30"
               class="form-control @error('section') is-invalid @enderror"
               value="{{ old('section', $offering?->section ?? 'A') }}" required>
        @error('section') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Capacity</label>
        <input type="number" name="capacity" min="1" max="65535"
               class="form-control @error('capacity') is-invalid @enderror"
               value="{{ old('capacity', $offering?->capacity) }}"
               placeholder="Optional">
        @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Offering Status</label>
        <select name="status" class="form-select" required>
            @foreach(['planned', 'active', 'closed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $offering?->status ?? 'planned') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Eligible Programmes</label>
        <p class="text-muted small">
            Select every programme whose students may register for this course.
            Programmes can belong to different departments.
        </p>

        <select name="programme_ids[]"
                class="form-select @error('programme_ids') is-invalid @enderror"
                multiple
                size="7"
                required>

            @php
                $selectedProgrammes = old(
                    'programme_ids',
                    $offering?->programmes->pluck('id')->all() ?? []
                );
            @endphp

            @foreach($programmes as $programme)
                <option value="{{ $programme->id }}"
                    @selected(in_array($programme->id, $selectedProgrammes))>
                    {{ $programme->name }} — {{ $programme->department->name }}
                </option>
            @endforeach
        </select>

        <small class="text-muted">
            On Mac, hold Command to select multiple programmes.
        </small>

        @error('programme_ids')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        @error('programme_ids.*')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>

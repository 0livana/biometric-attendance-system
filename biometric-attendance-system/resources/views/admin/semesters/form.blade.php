
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Academic Session</label>

        <select name="academic_session_id"
                class="form-select @error('academic_session_id') is-invalid @enderror"
                required>

            <option value="">Select academic session</option>

            @foreach($sessions as $session)
                <option value="{{ $session->id }}"
                    @selected(old('academic_session_id', $semester?->academic_session_id) == $session->id)>
                    {{ $session->name }}
                </option>
            @endforeach

        </select>

        @error('academic_session_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Semester Name</label>

        <select name="name"
                class="form-select @error('name') is-invalid @enderror"
                required>

            <option value="">Select semester</option>

            <option value="First Semester"
                @selected(old('name', $semester?->name) === 'First Semester')>
                First Semester
            </option>

            <option value="Second Semester"
                @selected(old('name', $semester?->name) === 'Second Semester')>
                Second Semester
            </option>

        </select>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Start Date</label>

        <input type="date"
               name="start_date"
               class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', $semester?->start_date?->format('Y-m-d')) }}"
               required>

        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">End Date</label>

        <input type="date"
               name="end_date"
               class="form-control @error('end_date') is-invalid @enderror"
               value="{{ old('end_date', $semester?->end_date?->format('Y-m-d')) }}"
               required>

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle"></i>
            The semester status is controlled automatically by its start
            and end dates. It will become active on the start date and
            close after the end date.
        </div>
    </div>

</div>

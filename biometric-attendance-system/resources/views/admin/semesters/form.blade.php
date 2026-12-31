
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

        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Example: First Semester"
               value="{{ old('name', $semester?->name) }}"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Semester Code</label>

        <input type="text"
               name="code"
               class="form-control @error('code') is-invalid @enderror"
               placeholder="Example: FIRST"
               value="{{ old('code', $semester?->code) }}"
               required>

        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>

        <select name="status" class="form-select" required>
            @foreach(['planned', 'active', 'closed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $semester?->status ?? 'planned') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        @error('status')
            <div class="text-danger small">{{ $message }}</div>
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

</div>

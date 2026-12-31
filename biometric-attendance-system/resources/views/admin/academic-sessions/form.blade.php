
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Academic Session Name</label>

        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Example: 2026/2027"
               value="{{ old('name', $session?->name) }}"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>

        <select name="status"
                class="form-select @error('status') is-invalid @enderror"
                required>

            @foreach(['planned', 'active', 'closed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $session?->status ?? 'planned') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach

        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Start Date</label>

        <input type="date"
               name="start_date"
               class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', $session?->start_date?->format('Y-m-d')) }}"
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
               value="{{ old('end_date', $session?->end_date?->format('Y-m-d')) }}"
               required>

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

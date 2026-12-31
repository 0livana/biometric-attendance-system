
<div class="row g-3">

    @if(!$student)
        <div class="col-md-6">
            <label class="form-label">Student User Account</label>
            <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                <option value="">Select student account</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        @selected(old('user_id') == $user->id)>
                        {{ $user->name }} — {{ $user->email }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @else
        <div class="col-md-6">
            <label class="form-label">Student Account</label>
            <input class="form-control" value="{{ $student->user->name }} — {{ $student->user->email }}" disabled>
        </div>
    @endif

    <div class="col-md-6">
        <label class="form-label">Matriculation Number</label>
        <input name="matric_number" class="form-control"
               value="{{ old('matric_number', $student?->matric_number) }}" required>
        @error('matric_number') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Programme</label>
        <select name="programme_id" class="form-select" required>
            <option value="">Select programme</option>
            @foreach($programmes as $programme)
                <option value="{{ $programme->id }}"
                    @selected(old('programme_id', $student?->programme_id) == $programme->id)>
                    {{ $programme->name }} — {{ $programme->department->name }}
                </option>
            @endforeach
        </select>
        @error('programme_id') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Current Academic Level</label>
        <select name="academic_level_id" class="form-select" required>
            <option value="">Select level</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}"
                    @selected(old('academic_level_id', $student?->academic_level_id) == $level->id)>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>
        @error('academic_level_id') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Admission Year</label>
        <input type="number" name="admission_year" min="2000"
               max="{{ now()->year + 1 }}" class="form-control"
               value="{{ old('admission_year', $student?->admission_year) }}" required>
        @error('admission_year') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Profile Status</label>
        <select name="status" class="form-select" required>
            @foreach(['active', 'suspended', 'graduated'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $student?->status ?? 'active') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

</div>

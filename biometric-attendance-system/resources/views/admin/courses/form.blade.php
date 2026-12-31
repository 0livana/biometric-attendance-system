
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Course Title</label>
        <input type="text" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $course?->title) }}"
               placeholder="Example: Introduction to Programming" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Course Code</label>
        <input type="text" name="code"
               class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $course?->code) }}"
               placeholder="Example: CSC 101" required>
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Department</label>
        <select name="department_id"
                class="form-select @error('department_id') is-invalid @enderror" required>
            <option value="">Select department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $course?->department_id) == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Academic Level</label>
        <select name="academic_level_id"
                class="form-select @error('academic_level_id') is-invalid @enderror" required>
            <option value="">Select academic level</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}"
                    @selected(old('academic_level_id', $course?->academic_level_id) == $level->id)>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>
        @error('academic_level_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Credit Units</label>
        <input type="number" name="credit_units" min="1" max="30"
               class="form-control @error('credit_units') is-invalid @enderror"
               value="{{ old('credit_units', $course?->credit_units ?? 3) }}" required>
        @error('credit_units') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Course Status</label>
        <select name="is_active" class="form-select" required>
            <option value="1"
                @selected((string) old('is_active', $course?->is_active ?? 1) === '1')>
                Active
            </option>
            <option value="0"
                @selected((string) old('is_active', $course?->is_active ?? 1) === '0')>
                Inactive
            </option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" maxlength="2000"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Optional course description">{{ old('description', $course?->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

</div>

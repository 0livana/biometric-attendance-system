
<div class="row g-3">

    @if(!$lecturer)
        <div class="col-md-6">
            <label class="form-label">Lecturer User Account</label>
            <select name="user_id" class="form-select" required>
                <option value="">Select lecturer account</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        @selected(old('user_id') == $user->id)>
                        {{ $user->name }} — {{ $user->email }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    @else
        <div class="col-md-6">
            <label class="form-label">Lecturer Account</label>
            <input class="form-control"
                   value="{{ $lecturer->user->name }} — {{ $lecturer->user->email }}"
                   disabled>
        </div>
    @endif

    <div class="col-md-6">
        <label class="form-label">Staff Number</label>
        <input name="staff_number" class="form-control"
               value="{{ old('staff_number', $lecturer?->staff_number) }}" required>
        @error('staff_number') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select" required>
            <option value="">Select department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $lecturer?->department_id) == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Designation</label>
        <input name="designation" class="form-control"
               value="{{ old('designation', $lecturer?->designation) }}"
               placeholder="Example: Lecturer II">
        @error('designation') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Profile Status</label>
        <select name="status" class="form-select" required>
            @foreach(['active', 'inactive'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $lecturer?->status ?? 'active') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

</div>

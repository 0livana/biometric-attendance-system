
@extends('layouts.admin')

@section('title', 'Register Attendance Device')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Register Attendance Device</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.devices.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Device Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}"
                           placeholder="e.g. DOU Portable Attendance Unit 01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control"
                           value="{{ old('serial_number') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Hardware Model</label>
                    <input type="text" name="hardware_model" class="form-control"
                           value="{{ old('hardware_model') }}"
                           placeholder="ESP32-S3 / DY50-2V1">
                </div>

                <div class="mb-3">
                    <label class="form-label">Firmware Version</label>
                    <input type="text" name="firmware_version" class="form-control"
                           value="{{ old('firmware_version') }}"
                           placeholder="e.g. 0.1.0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Assign Lecturer</label>
                    <select name="assigned_lecturer_profile_id" class="form-select">
                        <option value="">Leave unassigned</option>

                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}"
                                @selected(old('assigned_lecturer_profile_id') == $lecturer->id)>
                                {{ $lecturer->user->name }}
                                ({{ $lecturer->staff_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Register Device</button>
                    <a href="{{ route('admin.devices.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

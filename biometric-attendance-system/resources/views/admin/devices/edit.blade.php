
@extends('layouts.admin')

@section('title', 'Edit Attendance Device')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Attendance Device</h3>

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
            <form method="POST" action="{{ route('admin.devices.update', $device) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Device UID</label>
                    <input class="form-control" value="{{ $device->device_uid }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Device Name</label>
                    <input name="name" class="form-control"
                           value="{{ old('name', $device->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serial Number</label>
                    <input name="serial_number" class="form-control"
                           value="{{ old('serial_number', $device->serial_number) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Hardware Model</label>
                    <input name="hardware_model" class="form-control"
                           value="{{ old('hardware_model', $device->hardware_model) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Firmware Version</label>
                    <input name="firmware_version" class="form-control"
                           value="{{ old('firmware_version', $device->firmware_version) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Assigned Lecturer</label>
                    <select name="assigned_lecturer_profile_id" class="form-select">
                        <option value="">Unassigned</option>

                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}"
                                @selected(old('assigned_lecturer_profile_id', $device->assigned_lecturer_profile_id) == $lecturer->id)>
                                {{ $lecturer->user->name }}
                                ({{ $lecturer->staff_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.devices.show', $device) }}"
                   class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection

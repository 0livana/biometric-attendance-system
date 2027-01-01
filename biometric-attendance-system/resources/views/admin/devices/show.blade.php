
@extends('layouts.admin')

@section('title', 'Device Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>{{ $device->name }}</h3>
            <p class="text-muted mb-0">{{ $device->device_uid }}</p>
        </div>

        <a href="{{ route('admin.devices.index') }}"
           class="btn btn-outline-secondary">Back</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('new_device_secret'))
        <div class="alert alert-warning">
            <h5>New Device Secret — Displayed Once</h5>
            <p>Copy this secret and store it securely. It will not be displayed again.</p>

            <div class="input-group">
                <input id="deviceSecret" class="form-control"
                       value="{{ session('new_device_secret') }}" readonly>
                <button type="button" class="btn btn-dark"
                        onclick="copyDeviceSecret()">Copy Secret</button>
            </div>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5>Device Information</h5>

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <strong>UID</strong>
                    <p>{{ $device->device_uid }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Serial Number</strong>
                    <p>{{ $device->serial_number ?? 'Not supplied' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Hardware</strong>
                    <p>{{ $device->hardware_model ?? 'Not supplied' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Firmware</strong>
                    <p>{{ $device->firmware_version ?? 'Not supplied' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Assigned Lecturer</strong>
                    <p>{{ $device->assignedLecturer?->user?->name ?? 'Unassigned' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Status</strong>
                    <p>{{ ucfirst($device->status) }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Last Communication</strong>
                    <p>{{ $device->last_seen_at?->format('d M Y, h:i A') ?? 'Never connected' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Registered By</strong>
                    <p>{{ $device->creator?->name ?? 'Unknown' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($device->status !== 'revoked')
        <div class="card">
            <div class="card-body">
                <h5>Device Actions</h5>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    @if($device->status === 'active')
                        <form method="POST"
                              action="{{ route('admin.devices.deactivate', $device) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-outline-warning"
                                    onclick="return confirm('Deactivate this device?')">
                                Deactivate
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('admin.devices.rotate-secret', $device) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-outline-primary"
                                    onclick="return confirm('Rotate this device secret? The device will need the new secret.')">
                                Rotate Secret
                            </button>
                        </form>
                    @else
                        <form method="POST"
                              action="{{ route('admin.devices.activate', $device) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Activate Device</button>
                        </form>
                    @endif

                    <a href="{{ route('admin.devices.edit', $device) }}"
                       class="btn btn-outline-secondary">Edit Details</a>

                    <form method="POST"
                          action="{{ route('admin.devices.revoke', $device) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger"
                                onclick="return confirm('Permanently revoke this device? This action cannot be undone.')">
                            Revoke Device
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function copyDeviceSecret() {
    const field = document.getElementById('deviceSecret');
    field.select();
    field.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(field.value);
}
</script>
@endsection

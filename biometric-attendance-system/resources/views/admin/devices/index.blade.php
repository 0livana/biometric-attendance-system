
@extends('layouts.admin')

@section('title', 'Attendance Devices')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Attendance Devices</h3>
            <p class="text-muted mb-0">Register and manage portable attendance devices.</p>
        </div>

        @if(auth()->user()->hasPermission('attendance-devices.manage')
            || auth()->user()->hasRole('super-admin'))
            <a href="{{ route('admin.devices.create') }}" class="btn btn-primary">
                Register Device
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Search name, UID or serial number"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['pending', 'active', 'inactive', 'revoked'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100">Filter</button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('admin.devices.index') }}"
               class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Device UID</th>
                        <th>Assigned Lecturer</th>
                        <th>Last Seen</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($devices as $device)
                        <tr>
                            <td>
                                <strong>{{ $device->name }}</strong>
                                <div class="small text-muted">
                                    {{ $device->hardware_model ?? 'Model not specified' }}
                                </div>
                            </td>

                            <td>{{ $device->device_uid }}</td>

                            <td>
                                {{ $device->assignedLecturer?->user?->name ?? 'Unassigned' }}
                            </td>

                            <td>
                                {{ $device->last_seen_at?->format('d M Y, h:i A') ?? 'Never connected' }}
                            </td>

                            <td>
                                @php
                                    $badge = match($device->status) {
                                        'active' => 'success',
                                        'pending' => 'warning',
                                        'inactive' => 'secondary',
                                        'revoked' => 'danger',
                                        default => 'dark',
                                    };
                                @endphp

                                <span class="badge bg-{{ $badge }}">
                                    {{ ucfirst($device->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.devices.show', $device) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No attendance devices registered.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $devices->links() }}
        </div>
    </div>
</div>
@endsection

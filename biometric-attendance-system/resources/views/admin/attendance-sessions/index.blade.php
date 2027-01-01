
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Attendance Sessions</h3>
            <p class="text-muted mb-0">Create and monitor course attendance sessions.</p>
        </div>

        <a href="{{ route('admin.attendance-sessions.create') }}"
           class="btn btn-primary">
            Create Session
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-7">
                    <input name="search" class="form-control"
                           placeholder="Search session or course"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['scheduled', 'open', 'closed', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-dark w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Session</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Opening</th>
                            <th>Closing</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td>
                                    <strong>{{ $session->title }}</strong>
                                    <div class="small text-muted">
                                        {{ $session->creator->name }}
                                    </div>
                                </td>

                                <td>
                                    {{ $session->courseOffering->course->code }}
                                    <div class="small text-muted">
                                        {{ $session->courseOffering->course->title }}
                                    </div>
                                </td>

                                <td>{{ $session->session_date->format('d M Y') }}</td>

                                <td>{{ $session->scheduled_open_at->format('h:i A') }}</td>

                                <td>{{ $session->scheduled_close_at->format('h:i A') }}</td>

                                <td>
                                    @php
                                        $badge = match($session->status) {
                                            'open' => 'success',
                                            'scheduled' => 'warning',
                                            'closed' => 'secondary',
                                            default => 'danger',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($session->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.attendance-sessions.show', $session) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No attendance sessions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $sessions->links() }}
        </div>
    </div>
</div>
@endsection

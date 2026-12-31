
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Academic Sessions</h3>
            <p class="text-muted mb-0">Manage the university academic calendar.</p>
        </div>

        @if(auth()->user()->hasPermission('sessions.manage') ||
            auth()->user()->hasRole('super-admin'))

            <a href="{{ route('admin.academic-sessions.create') }}"
            class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Academic Session
            </a>

        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search academic session..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['planned', 'active', 'closed'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-dark">Filter</button>
                    <a href="{{ route('admin.academic-sessions.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Academic Session</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Semesters</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $session->name }}
                                </td>

                                <td>
                                    {{ $session->start_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $session->end_date->format('d M Y') }}
                                </td>

                                <td>{{ $session->semesters_count }}</td>

                                <td>
                                    @php
                                        $badge = match($session->status) {
                                            'active' => 'success',
                                            'closed' => 'secondary',
                                            default => 'warning',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($session->status) }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    @if(auth()->user()->hasPermission('sessions.manage') ||
                                        auth()->user()->hasRole('super-admin'))

                                        <a href="{{ route('admin.academic-sessions.edit', $session) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No academic sessions found.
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

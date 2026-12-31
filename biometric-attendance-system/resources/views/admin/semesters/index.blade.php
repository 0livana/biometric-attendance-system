
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Semesters</h3>
            <p class="text-muted mb-0">
                Manage semesters within academic sessions.
            </p>
        </div>

        @if(auth()->user()->hasPermission('semesters.manage') ||
            auth()->user()->hasRole('super-admin'))

            <a href="{{ route('admin.semesters.create') }}"
            class="btn btn-primary">
                Add Semester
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

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search semester..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="academic_session_id" class="form-select">
                        <option value="">All academic sessions</option>

                        @foreach($sessions as $session)
                            <option value="{{ $session->id }}"
                                @selected(request('academic_session_id') == $session->id)>
                                {{ $session->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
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

                <div class="col-md-3">
                    <button class="btn btn-dark">Filter</button>

                    <a href="{{ route('admin.semesters.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Semester</th>
                            <th>Academic Session</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($semesters as $semester)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $semester->name }}
                                </td>

                                <td>
                                    {{ $semester->academicSession->name }}
                                </td>

                                <td>
                                    {{ $semester->start_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $semester->end_date->format('d M Y') }}
                                </td>

                                <td>
                                    @php
                                        $badge = match($semester->status) {
                                            'active' => 'success',
                                            'closed' => 'secondary',
                                            default => 'warning',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($semester->status) }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    @if(auth()->user()->hasPermission('semesters.manage') ||
                                        auth()->user()->hasRole('super-admin'))

                                        <a href="{{ route('admin.semesters.edit', $semester) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No semesters found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $semesters->links() }}

        </div>
    </div>

</div>
@endsection

@extends('layouts.admin')

@section('title', 'Programmes')
@section('page_heading', 'Programme Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Academic Programmes</h4>
        <p class="text-muted mb-0">Manage university programmes.</p>
    </div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('programmes.create'))
        <a href="{{ route('admin.programmes.create') }}"
           class="btn btn-primary">
            + Add Programme
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-8">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search programme, code or department..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Search</button>

                <a href="{{ route('admin.programmes.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Programme</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Faculty</th>
                        <th>Award</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($programmes as $programme)

                        <tr>
                            <td class="fw-semibold">{{ $programme->name }}</td>
                            <td>{{ $programme->code }}</td>
                            <td>{{ $programme->department->name }}</td>
                            <td>{{ $programme->department->faculty->name }}</td>
                            <td>{{ $programme->award_type ?? '—' }}</td>
                            <td>
                                {{ $programme->duration_years
                                    ? $programme->duration_years . ' years'
                                    : '—' }}
                            </td>

                            <td>
                                @if($programme->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('programmes.edit'))
                                    <a href="{{ route('admin.programmes.edit', $programme) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                @else
                                    <span class="text-muted">View only</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No programmes found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $programmes->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
@extends('layouts.admin')

@section('title', 'Academic Levels')
@section('page_heading', 'Academic Level Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Academic Levels</h4>
        <p class="text-muted mb-0">Manage academic levels across programmes.</p>
    </div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('levels.manage'))
        <a href="{{ route('admin.levels.create') }}"
           class="btn btn-primary">
            + Add Level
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

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Level</th>
                        <th>Code</th>
                        <th>Sequence</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($levels as $level)

                        <tr>
                            <td class="fw-semibold">{{ $level->name }}</td>
                            <td>{{ $level->code }}</td>
                            <td>{{ $level->sequence }}</td>

                            <td>
                                @if($level->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('levels.manage'))
                                    <a href="{{ route('admin.levels.edit', $level) }}"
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
                            <td colspan="5" class="text-center text-muted py-4">
                                No academic levels registered.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $levels->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
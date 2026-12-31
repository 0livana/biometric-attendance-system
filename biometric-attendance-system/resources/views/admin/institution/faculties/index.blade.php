@extends('layouts.admin')

@section('title', 'Faculties')
@section('page_heading', 'Faculty Management')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Faculties</h4>
    <p class="text-muted">Manage the university's faculty records.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

@if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('faculties.create'))

<div class="card stat-card mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Add Faculty</h5>

        <form method="POST" action="{{ route('admin.faculties.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Faculty Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Faculty Code</label>
                    <input type="text" name="code" class="form-control"
                           value="{{ old('code') }}" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                           value="{{ old('description') }}">
                </div>

            </div>

            <button class="btn btn-primary mt-3">Save Faculty</button>

        </form>

    </div>
</div>

@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Registered Faculties</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Faculty</th>
                        <th>Code</th>
                        <th>Departments</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($faculties as $faculty)

                        <tr>
                            <td class="fw-semibold">{{ $faculty->name }}</td>
                            <td>{{ $faculty->code }}</td>
                            <td>{{ $faculty->departments_count }}</td>

                            <td>
                                @if($faculty->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('faculties.edit'))

                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editFaculty{{ $faculty->id }}">
                                        Edit
                                    </button>

                                    <div class="modal fade"
                                         id="editFaculty{{ $faculty->id }}"
                                         tabindex="-1">

                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <form method="POST"
                                                      action="{{ route('admin.faculties.update', $faculty) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Faculty</h5>
                                                        <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <label class="form-label">Faculty Name</label>
                                                        <input name="name" class="form-control mb-3"
                                                               value="{{ $faculty->name }}" required>

                                                        <label class="form-label">Faculty Code</label>
                                                        <input name="code" class="form-control mb-3"
                                                               value="{{ $faculty->code }}" required>

                                                        <label class="form-label">Description</label>
                                                        <textarea name="description"
                                                                  class="form-control mb-3">{{ $faculty->description }}</textarea>

                                                        <label class="form-label">Status</label>
                                                        <select name="is_active" class="form-select">
                                                            <option value="1" @selected($faculty->is_active)>Active</option>
                                                            <option value="0" @selected(!$faculty->is_active)>Inactive</option>
                                                        </select>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button class="btn btn-primary">Save Changes</button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>

                                    </div>

                                @else
                                    <span class="text-muted">View only</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No faculties have been registered.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{ $faculties->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
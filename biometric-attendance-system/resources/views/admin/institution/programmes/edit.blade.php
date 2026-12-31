@extends('layouts.admin')

@section('title', 'Edit Programme')
@section('page_heading', 'Edit Programme')

@section('content')

<h4 class="fw-bold mb-4">Edit Academic Programme</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.programmes.update', $programme) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Department</label>

                <select name="department_id" class="form-select" required>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected(old('department_id', $programme->department_id) == $department->id)>
                            {{ $department->name }} — {{ $department->faculty->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Programme Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $programme->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Programme Code</label>
                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $programme->code) }}"
                       required>
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Award Type</label>
                    <input type="text"
                           name="award_type"
                           class="form-control"
                           value="{{ old('award_type', $programme->award_type) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Duration (Years)</label>
                    <input type="number"
                           name="duration_years"
                           class="form-control"
                           min="1"
                           max="10"
                           value="{{ old('duration_years', $programme->duration_years) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Status</label>

                    <select name="is_active" class="form-select">
                        <option value="1"
                            @selected(old('is_active', (int) $programme->is_active) == 1)>
                            Active
                        </option>

                        <option value="0"
                            @selected(old('is_active', (int) $programme->is_active) == 0)>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button class="btn btn-primary">Save Changes</button>

                <a href="{{ route('admin.programmes.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
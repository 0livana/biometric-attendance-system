@extends('layouts.admin')

@section('title', 'Create Programme')
@section('page_heading', 'Create Programme')

@section('content')

<h4 class="fw-bold mb-1">Add Academic Programme</h4>

<p class="text-muted mb-4">
    Register a programme under its appropriate department.
</p>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        @if($departments->isEmpty())

            <div class="alert alert-warning">
                No active departments are available. Register a department first.
            </div>

        @else

            <form method="POST" action="{{ route('admin.programmes.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Department</label>

                    <select name="department_id" class="form-select" required>
                        <option value="">Select Department</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(old('department_id') == $department->id)>
                                {{ $department->name }} — {{ $department->faculty->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Programme Name</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Programme Code</label>
                        <input type="text"
                               name="code"
                               class="form-control"
                               value="{{ old('code') }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Award Type</label>
                        <input type="text"
                               name="award_type"
                               class="form-control"
                               placeholder="e.g. B.Sc."
                               value="{{ old('award_type') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Duration (Years)</label>
                        <input type="number"
                               name="duration_years"
                               class="form-control"
                               min="1"
                               max="10"
                               value="{{ old('duration_years') }}">
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Save Programme</button>

                    <a href="{{ route('admin.programmes.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        @endif

    </div>
</div>

@endsection
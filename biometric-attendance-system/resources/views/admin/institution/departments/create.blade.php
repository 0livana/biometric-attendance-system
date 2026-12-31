@extends('layouts.admin')

@section('title', 'Create Department')
@section('page_heading', 'Create Department')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Add Department</h4>
    <p class="text-muted">Register a department under a faculty.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        @if($faculties->isEmpty())
            <div class="alert alert-warning">
                No active faculty is available. Create or activate a faculty first.
            </div>
        @else

            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Faculty</label>

                    <select name="faculty_id" class="form-select" required>
                        <option value="">Select Faculty</option>

                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}"
                                @selected(old('faculty_id') == $faculty->id)>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Department Name</label>
                        <input type="text" name="name"
                               value="{{ old('name') }}"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Department Code</label>
                        <input type="text" name="code"
                               value="{{ old('code') }}"
                               class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Save Department</button>

                    <a href="{{ route('admin.departments.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        @endif

    </div>
</div>

@endsection
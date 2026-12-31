@extends('layouts.admin')

@section('title', 'Edit Department')
@section('page_heading', 'Edit Department')

@section('content')

<h4 class="fw-bold mb-4">Edit Department</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.departments.update', $department) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Faculty</label>

                <select name="faculty_id" class="form-select" required>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}"
                            @selected(old('faculty_id', $department->faculty_id) == $faculty->id)>
                            {{ $faculty->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name', $department->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department Code</label>
                <input type="text" name="code"
                       class="form-control"
                       value="{{ old('code', $department->code) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="3">{{ old('description', $department->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

                <select name="is_active" class="form-select">
                    <option value="1" @selected(old('is_active', (int) $department->is_active) == 1)>
                        Active
                    </option>
                    <option value="0" @selected(old('is_active', (int) $department->is_active) == 0)>
                        Inactive
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">Save Changes</button>

            <a href="{{ route('admin.departments.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
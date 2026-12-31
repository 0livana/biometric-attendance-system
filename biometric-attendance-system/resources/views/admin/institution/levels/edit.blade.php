@extends('layouts.admin')

@section('title', 'Edit Academic Level')
@section('page_heading', 'Edit Academic Level')

@section('content')

<h4 class="fw-bold mb-4">Edit Academic Level</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.levels.update', $level) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Level Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $level->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Level Code</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $level->code) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sequence</label>

                <input type="number"
                       name="sequence"
                       class="form-control"
                       min="1"
                       max="1000"
                       value="{{ old('sequence', $level->sequence) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

                <select name="is_active" class="form-select">
                    <option value="1"
                        @selected(old('is_active', (int) $level->is_active) == 1)>
                        Active
                    </option>

                    <option value="0"
                        @selected(old('is_active', (int) $level->is_active) == 0)>
                        Inactive
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">Save Changes</button>

            <a href="{{ route('admin.levels.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
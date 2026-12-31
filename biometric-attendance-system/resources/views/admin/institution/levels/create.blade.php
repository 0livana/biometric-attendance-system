@extends('layouts.admin')

@section('title', 'Create Academic Level')
@section('page_heading', 'Create Academic Level')

@section('content')

<h4 class="fw-bold mb-4">Add Academic Level</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card stat-card">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('admin.levels.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Level Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="e.g. 100 Level"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Level Code</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       placeholder="e.g. 100"
                       value="{{ old('code') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sequence</label>

                <input type="number"
                       name="sequence"
                       class="form-control"
                       min="1"
                       max="1000"
                       value="{{ old('sequence') }}"
                       required>

                <div class="form-text">
                    Controls the order in which levels appear.
                </div>
            </div>

            <button class="btn btn-primary">Save Level</button>

            <a href="{{ route('admin.levels.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
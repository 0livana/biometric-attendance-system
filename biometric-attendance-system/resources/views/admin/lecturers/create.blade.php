
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Create Lecturer Profile</h3>
    <p class="text-muted mb-4">Link an existing lecturer account to a department.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.lecturers.store') }}">
                @csrf

                @include('admin.lecturers.form', ['lecturer' => null])

                <div class="mt-4">
                    <button class="btn btn-primary">Save Lecturer Profile</button>
                    <a href="{{ route('admin.lecturers.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

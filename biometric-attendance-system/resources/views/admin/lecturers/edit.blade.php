
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Lecturer Profile</h3>
    <p class="text-muted mb-4">{{ $lecturer->user->name }}</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.lecturers.update', $lecturer) }}">
                @csrf
                @method('PUT')

                @include('admin.lecturers.form', ['lecturer' => $lecturer])

                <div class="mt-4">
                    <button class="btn btn-primary">Update Lecturer Profile</button>
                    <a href="{{ route('admin.lecturers.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

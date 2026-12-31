
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-1">Edit Course</h3>
    <p class="text-muted mb-4">Update course catalogue information.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.courses.update', $course) }}">
                @csrf
                @method('PUT')

                @include('admin.courses.form', ['course' => $course])

                <div class="mt-4">
                    <button class="btn btn-primary">Update Course</button>
                    <a href="{{ route('admin.courses.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

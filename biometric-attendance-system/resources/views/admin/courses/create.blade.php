
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-1">Create Course</h3>
    <p class="text-muted mb-4">Add a course to the university course catalogue.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.courses.store') }}">
                @csrf

                @include('admin.courses.form', ['course' => null])

                <div class="mt-4">
                    <button class="btn btn-primary">Save Course</button>
                    <a href="{{ route('admin.courses.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

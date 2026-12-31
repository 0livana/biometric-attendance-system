
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Student Profile</h3>
    <p class="text-muted mb-4">{{ $student->user->name }} — {{ $student->matric_number }}</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.students.update', $student) }}">
                @csrf
                @method('PUT')

                @include('admin.students.form', ['student' => $student])

                <div class="mt-4">
                    <button class="btn btn-primary">Update Student Profile</button>
                    <a href="{{ route('admin.students.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

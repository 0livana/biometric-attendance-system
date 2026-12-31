
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Create Student Profile</h3>
    <p class="text-muted mb-4">Link an existing student account to academic records.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.students.store') }}">
                @csrf

                @include('admin.students.form', ['student' => null])

                <div class="mt-4">
                    <button class="btn btn-primary">Save Student Profile</button>
                    <a href="{{ route('admin.students.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

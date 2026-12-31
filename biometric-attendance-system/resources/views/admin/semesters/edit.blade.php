
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-1">Edit Semester</h3>
    <p class="text-muted mb-4">Update semester information.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.semesters.update', $semester) }}">
                @csrf
                @method('PUT')

                @include('admin.semesters.form', [
                    'semester' => $semester
                ])

                <div class="mt-4">
                    <button class="btn btn-primary">
                        Update Semester
                    </button>

                    <a href="{{ route('admin.semesters.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection

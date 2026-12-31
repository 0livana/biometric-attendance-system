
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-1">Create Semester</h3>
    <p class="text-muted mb-4">Create a semester under an academic session.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.semesters.store') }}">
                @csrf

                @include('admin.semesters.form', [
                    'semester' => null
                ])

                <div class="mt-4">
                    <button class="btn btn-primary">
                        Save Semester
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

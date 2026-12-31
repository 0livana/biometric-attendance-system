
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Create Academic Session</h3>
        <p class="text-muted">Add a new academic session to the system.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.academic-sessions.store') }}">
                @csrf

                @include('admin.academic-sessions.form', [
                    'session' => null
                ])

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Save Academic Session
                    </button>

                    <a href="{{ route('admin.academic-sessions.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection

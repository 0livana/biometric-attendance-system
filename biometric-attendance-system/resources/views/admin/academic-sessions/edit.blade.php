
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Edit Academic Session</h3>
        <p class="text-muted">Update academic session information.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.academic-sessions.update', $academicSession) }}">
                @csrf
                @method('PUT')

                @include('admin.academic-sessions.form', [
                    'session' => $academicSession
                ])

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update Academic Session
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

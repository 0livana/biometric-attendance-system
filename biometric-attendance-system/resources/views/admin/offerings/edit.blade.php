
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-1">Edit Course Offering</h3>
    <p class="text-muted mb-4">Update the course offering and its eligible programmes.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.offerings.update', $offering) }}">
                @csrf
                @method('PUT')

                @include('admin.offerings.form', ['offering' => $offering])

                <div class="mt-4">
                    <button class="btn btn-primary">Update Offering</button>
                    <a href="{{ route('admin.offerings.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

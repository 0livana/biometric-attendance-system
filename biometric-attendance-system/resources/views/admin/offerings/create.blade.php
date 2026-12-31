
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-1">Create Course Offering</h3>
    <p class="text-muted mb-4">Schedule a course for an academic semester.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.offerings.store') }}">
                @csrf

                @include('admin.offerings.form', ['offering' => null])

                <div class="mt-4">
                    <button class="btn btn-primary">Save Offering</button>
                    <a href="{{ route('admin.offerings.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

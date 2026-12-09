@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="page-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h4 mb-1">{{ $course->title }}</h1>
            <p class="text-muted small mb-0">Course details</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="small text-muted">Price</div>
                <div class="h5 mb-0">{{ number_format($course->price, 2) }} EGP</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="small text-muted">Duration</div>
                <div class="h5 mb-0">{{ $course->duration }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="small text-muted">Course ID</div>
                <div class="h5 mb-0">#{{ $course->id }}</div>
            </div>
        </div>
    </div>

    <h2 class="h6 fw-bold mb-2">Description</h2>
    <p class="text-muted">{{ $course->description ?: 'No description yet.' }}</p>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-primary">Edit course</a>
        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Delete this course?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
        </form>
    </div>
</div>
@endsection
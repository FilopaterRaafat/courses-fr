@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
<div class="page-hero mb-4">
    <div class="position-relative">
        <h1 class="h4 fw-bold mb-1">Add course</h1>
        <p class="opacity-75 mb-0">Create a new course for the center.</p>
    </div>
</div>

<div class="page-card p-3 p-md-4">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Duration</label>
                <input type="number" name="duration" value="{{ old('duration') }}" class="form-control" required>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('courses.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
@endsection
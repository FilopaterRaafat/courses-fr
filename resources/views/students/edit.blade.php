@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="page-hero mb-4">
    <div class="position-relative">
        <h1 class="h4 fw-bold mb-1">Edit student</h1>
        <p class="opacity-75 mb-0">Update the details of {{ $student->name }}.</p>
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

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Course</label>
                <select name="course_id" class="form-select">
                    <option value="">Choose course</option>
                    @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(old('course_id', $student->course_id) == $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('students.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
@endsection
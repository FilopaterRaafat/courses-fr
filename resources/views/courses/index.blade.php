@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="page-hero mb-4">
    <div class="position-relative">
        <h1 class="h4 fw-bold mb-1">Courses</h1>
        <p class="opacity-75 mb-0">Everything we teach, in one place.</p>
    </div>
</div>

<div class="page-card p-3 p-md-4">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm">Add New Course</a>
    </div>

    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Students</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $course->title }}</td>
                    <td>{{ $course->price }}</td>
                    <td>{{ $course->duration }}</td>
                    <td><span class="badge text-bg-light">{{ $course->students_count }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-secondary btn-sm">View</a>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No courses yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $courses->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dash-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 2rem;
        color: #fff;
        background: linear-gradient(135deg, #0f172a 0%, #312e81 60%, #4f46e5 100%);
    }

    .dash-hero::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -90px;
        top: -120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .09);
    }

    .dash-stat {
        height: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        background: #fff;
        padding: 1.25rem;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dash-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
    }

    .dash-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: .75rem;
        font-size: 1.15rem;
        margin-bottom: .9rem;
    }

    .dash-panel {
        height: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        background: #fff;
    }

    .dash-list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: .8rem 0;
        border-bottom: 1px solid #f1f3f9;
    }

    .dash-list-item:last-child {
        border-bottom: 0;
    }
</style>

<div class="dash-hero mb-4">
    <div class="position-relative">
        <p class="text-uppercase small opacity-75 mb-2">Dashboard</p>
        <h1 class="h3 fw-bold mb-2">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="opacity-75 mb-4">Here is what is happening in the center right now.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('courses.create') }}" class="btn btn-light btn-sm fw-semibold">Add course</a>
            <a href="{{ route('students.create') }}" class="btn btn-outline-light btn-sm">Add student</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="dash-stat">
            <div class="dash-icon" style="background:#eef2ff">📚</div>
            <div class="small text-muted">Courses</div>
            <div class="h3 fw-bold mb-0">{{ $coursesCount }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dash-stat">
            <div class="dash-icon" style="background:#ecfdf5">🎓</div>
            <div class="small text-muted">Students</div>
            <div class="h3 fw-bold mb-0">{{ $studentsCount }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dash-stat">
            <div class="dash-icon" style="background:#fff7ed">✨</div>
            <div class="small text-muted">New this month</div>
            <div class="h3 fw-bold mb-0">{{ $newStudents }}</div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="dash-panel p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0">Latest students</h2>
                <a href="{{ route('students.index') }}" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestStudents as $student)
                        <tr>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->course->title ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No students yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="dash-panel p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0">Latest courses</h2>
                <a href="{{ route('courses.index') }}" class="small">View all</a>
            </div>
            @forelse ($latestCourses as $course)
            <div class="dash-list-item">
                <div>
                    <div class="fw-semibold">{{ $course->title }}</div>
                    <div class="small text-muted">{{ $course->duration }} · {{ number_format($course->price, 2) }} EGP</div>
                </div>
                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-secondary btn-sm">View</a>
            </div>
            @empty
            <p class="text-muted small mb-0 py-3">No courses yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
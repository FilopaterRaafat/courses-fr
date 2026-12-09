@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .tc-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 4rem 1.5rem;
        color: #fff;
        background: linear-gradient(135deg, #0f172a 0%, #312e81 60%, #4f46e5 100%);

    }

    .tc-hero::after {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        right: -120px;
        top: -140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .tc-hero h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.15;
    }

    .tc-badge {
        display: inline-block;
        font-size: .78rem;
        letter-spacing: .06em;
        text-transform: uppercase;
        background: rgba(255, 255, 255, .15);
        border: 1px solid rgba(255, 255, 255, .25);
        padding: .35rem .8rem;
        border-radius: 999px;
        margin-bottom: 1.25rem;
    }

    .tc-feature {
        height: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.75rem 1.5rem;
        background: #fff;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .tc-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
    }

    .tc-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: .85rem;
        font-size: 1.3rem;
        margin-bottom: 1rem;
        background: #eef2ff;
    }

    .tc-cta {
        border-radius: 1.25rem;
        padding: 2.5rem 1.5rem;
        background: #0f172a;
        color: #fff;
    }

    .tc-stats .small {
        color: #6b7280 !important;
    }
</style>

<div class="tc-hero">
    <div class="row align-items-center g-4 position-relative">
        <div class="col-lg-7 text-center text-lg-start">
            <span class="tc-badge">Enrollment open</span>
            <h1 class="mb-3">Learn today, work tomorrow.</h1>
            <p class="mb-4 opacity-75" style="max-width: 34rem;">
                Hands-on training in accounting, HR, sales and software.
                Small groups, real projects, and instructors who work in the field.
            </p>
            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                <a href="{{ route('courses.index') }}" class="btn btn-light btn-lg px-4 fw-semibold">Browse Courses</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">Talk to us</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                <div class="bg-white text-dark rounded-4 p-4 shadow-sm tc-stats">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="h4 fw-bold mb-0">12+</div>
                            <div class="small text-muted">Courses</div>
                        </div>
                        <div class="col-6">
                            <div class="h4 fw-bold mb-0">400+</div>
                            <div class="small text-muted">Graduates</div>
                        </div>
                        <div class="col-6">
                            <div class="h4 fw-bold mb-0">8</div>
                            <div class="small text-muted">Instructors</div>
                        </div>
                        <div class="col-6">
                            <div class="h4 fw-bold mb-0">4.8</div>
                            <div class="small text-muted">Average rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3 mt-4">
        <div class="col-md-4">
            <div class="tc-feature">
                <div class="tc-icon">🎯</div>
                <h2 class="h6 fw-bold mb-2">Practical training</h2>
                <p class="text-muted small mb-0">Every course ends with a real project you can show in an interview.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tc-feature">
                <div class="tc-icon">👩‍🏫</div>
                <h2 class="h6 fw-bold mb-2">Working instructors</h2>
                <p class="text-muted small mb-0">Our trainers are still doing the job, so you learn what the market actually asks for.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tc-feature">
                <div class="tc-icon">🚀</div>
                <h2 class="h6 fw-bold mb-2">Career support</h2>
                <p class="text-muted small mb-0">CV review, mock interviews and job leads until you land your first role.</p>
            </div>
        </div>
    </div>

    <div class="tc-cta mt-4 text-center">
        <h2 class="h4 fw-bold mb-2">Not sure which course fits you?</h2>
        <p class="opacity-75 mb-4">Send us a message and we will point you to the right track.</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-4 fw-semibold">Contact us</a>
    </div>
    <style>
        .tc-photo {
            width: 100%;
            max-width: 260px;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
        }

        .tc-dev {
            border: 1px solid #e5e7eb;
            border-radius: 1.25rem;
            padding: 2rem;
            background: #f8fafc;
        }

        .tc-mini {
            border-left: 3px solid #4f46e5;
            padding-left: .9rem;
        }
    </style>

    <div class="row g-4 mt-5 align-items-center">
        <div class="col-lg-7">
            <h2 class="h4 fw-bold mb-3">About the center</h2>
            <p class="text-muted mb-3">
                We started as a small classroom in Alexandria with one idea: people learn faster
                when they build something real. So every track here ends with a project, not a certificate.
            </p>
            <p class="text-muted mb-0">
                Groups stay small on purpose, so the instructor knows your name, sees your work
                and can tell you exactly what to fix.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="tc-mini">
                <p class="mb-2 fw-semibold">What you can study</p>
                <p class="text-muted small mb-0">
                    Accounting and bookkeeping, HR and recruitment, sales and customer service,
                    and web development with PHP and Laravel. Each track runs for 6 to 10 weeks,
                    two evenings a week.
                </p>
            </div>
        </div>
    </div>

    <div class="tc-dev mt-5">
        <div class="row g-4 align-items-center">
            <div class="col-md-4 text-center text-md-start">
                <img src="{{ asset('images/me.jpg') }}" alt="Filopater Raafat" class="tc-photo">
            </div>
            <div class="col-md-8">
                <p class="text-uppercase small text-muted mb-1">Built by</p>
                <h2 class="h4 fw-bold mb-2">Filopater Raafat</h2>
                <p class="text-muted mb-3">
                    I work in HR and I build software. This platform is my own project:
                    courses, students, enrollment and search, all written with Laravel and MySQL.
                    I like making the boring parts of HR work take ten seconds instead of an hour.
                </p>
                <a href="https://www.linkedin.com/in/filopater-raafat-61664b20b" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">LinkedIn</a>
            </div>
        </div>
    </div>
    <style>
        .tc-quote {
            height: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            padding: 1.5rem;
            background: #fff;
        }

        .tc-stars {
            color: #f59e0b;
            letter-spacing: .12em;
            font-size: .95rem;
        }
    </style>

    <div class="mt-5">
        <h2 class="h4 fw-bold mb-1">What our students say</h2>
        <p class="text-muted mb-4">Feedback from people who finished a track with us.</p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="tc-quote">
                    <div class="tc-stars mb-2">★★★★★</div>
                    <p class="mb-3">"I came in knowing nothing about Excel and left running the attendance sheet for 200 employees."</p>
                    <div class="fw-semibold">Nour H.</div>
                    <div class="small text-muted">HR track</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tc-quote">
                    <div class="tc-stars mb-2">★★★★★</div>
                    <p class="mb-3">"The project at the end is what got me the interview. They asked about it for twenty minutes."</p>
                    <div class="fw-semibold">Ahmed S.</div>
                    <div class="small text-muted">Web development track</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tc-quote">
                    <div class="tc-stars mb-2">★★★★☆</div>
                    <p class="mb-3">"Small group made the difference. You can't hide in the back, and that is a good thing."</p>
                    <div class="fw-semibold">Mariam K.</div>
                    <div class="small text-muted">Accounting track</div>
                </div>
            </div>
        </div>
    </div>
    @endsection
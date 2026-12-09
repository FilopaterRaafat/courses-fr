@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="page-hero mb-4">
    <div class="position-relative">
        <h1 class="h4 fw-bold mb-1">Contact us</h1>
        <p class="opacity-75 mb-0">We usually reply within one working day.</p>
    </div>
</div>

<div class="page-card p-4 p-md-5">
    <p class="text-muted mb-4">
        Have a question about a course? Reach us any time and we will get back to you.
    </p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="panel panel-hover p-3">
                <div class="icon-badge" style="background:#eef2ff">✉️</div>
                <div class="text-uppercase text-muted small mb-1">Email</div>
                <div class="fw-semibold">info@trainingcenter.com</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-hover p-3">
                <div class="icon-badge" style="background:#ecfdf5">📞</div>
                <div class="text-uppercase text-muted small mb-1">Phone</div>
                <div class="fw-semibold">+20 100 000 0000</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-hover p-3">
                <div class="icon-badge" style="background:#fff7ed">📍</div>
                <div class="text-uppercase text-muted small mb-1">Address</div>
                <div class="fw-semibold">Alexandria, Egypt</div>
            </div>
        </div>
    </div>
</div>
@endsection
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Center')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            if (saved === 'dark') {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        })();
    </script>

    <style>
        body {
            background-color: #f6f7fb;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #eceef3;
        }

        .topbar .navbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: #1b2437;
        }

        .topbar .nav-link {
            color: #5b6577;
            font-weight: 500;
            padding: .5rem .9rem;
            border-radius: 8px;
        }

        .topbar .nav-link:hover {
            background: #f1f3f9;
            color: #1b2437;
        }

        .topbar .nav-link.active {
            background: #eaf0ff;
            color: #2b59ff;
        }

        .page-card {
            background: #fff;
            border: 0;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .06), 0 8px 24px rgba(16, 24, 40, .04);
        }

        .app-footer {
            color: #8a93a6;
            font-size: .9rem;
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            border-radius: 1.25rem;
            padding: 1.75rem 2rem;
            color: #fff;
            background: linear-gradient(135deg, #0f172a 0%, #312e81 60%, #4f46e5 100%);
        }

        .page-hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -80px;
            top: -110px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .09);
        }

        .panel {
            height: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            background: #fff;
        }

        .panel-hover {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .panel-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
        }

        .icon-badge {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: .75rem;
            font-size: 1.15rem;
            margin-bottom: .9rem;
        }

        [data-bs-theme="dark"] body {
            background-color: #0b1220;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .topbar {
            background: #111a2e;
            border-bottom-color: #1e293b;
        }

        [data-bs-theme="dark"] .topbar .navbar-brand {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .topbar .nav-link {
            color: #a5b0c2;
        }

        [data-bs-theme="dark"] .topbar .nav-link:hover {
            background: #1b2740;
            color: #fff;
        }

        [data-bs-theme="dark"] .topbar .nav-link.active {
            background: #1e2a4a;
            color: #8ba4ff;
        }

        [data-bs-theme="dark"] .page-card,
        [data-bs-theme="dark"] .panel,
        [data-bs-theme="dark"] .dash-panel,
        [data-bs-theme="dark"] .dash-stat {
            background: #111a2e;
            border-color: #1e293b;
            box-shadow: none;
        }

        [data-bs-theme="dark"] .table-light {
            --bs-table-bg: #16203a;
            --bs-table-color: #cbd5e1;
            --bs-table-border-color: #1e293b;
        }

        [data-bs-theme="dark"] .table {
            --bs-table-hover-bg: #16203a;
            color: #cbd5e1;
        }

        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #0f1729;
            border-color: #24314d;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .dash-list-item {
            border-bottom-color: #1e293b;
        }

        [data-bs-theme="dark"] .app-footer {
            color: #64748b;
        }

        [data-bs-theme="dark"] .tc-feature,
        [data-bs-theme="dark"] .tc-quote {
            background: #111a2e;
            border-color: #1e293b;
        }

        [data-bs-theme="dark"] .tc-dev {
            background: #0f1729;
            border-color: #1e293b;
        }

        [data-bs-theme="dark"] .tc-icon {
            background: #1e2a4a;
        }

        [data-bs-theme="dark"] .tc-stars {
            color: #fbbf24;
        }

        /* ===== Mobile fixes ===== */
        main.container {
            padding-left: .85rem;
            padding-right: .85rem;
        }

        .page-card img,
        main img {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 767.98px) {
            body {
                overflow-x: hidden;
            }

            .page-hero {
                padding: 1.5rem 1.25rem;
                border-radius: 1rem;
            }

            .page-hero::after {
                width: 200px;
                height: 200px;
                right: -70px;
                top: -80px;
            }

            .page-hero h1 {
                font-size: 1.45rem;
            }

            .page-card {
                border-radius: 12px;
            }

            .tc-hero {
                padding: 2.25rem 1.25rem !important;
                border-radius: 1rem !important;
            }

            .tc-hero h1 {
                font-size: 1.9rem !important;
            }

            .tc-feature,
            .tc-quote,
            .tc-dev {
                padding: 1.25rem !important;
            }

            .tc-cta {
                padding: 1.75rem 1.25rem !important;
            }

            .btn-lg {
                font-size: 1rem;
                padding: .6rem 1.1rem;
            }

            h1,
            .h1 {
                font-size: 1.6rem;
            }

            h2,
            .h2 {
                font-size: 1.35rem;
            }

            h3,
            .h3 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light topbar py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Training Center</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-2 align-items-lg-center">
                    <li class="nav-item">
                        <button type="button" class="btn btn-outline-secondary btn-sm ms-lg-2 mt-2 mt-lg-0" id="themeToggle">🌙</button>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm ms-lg-2 mt-2 mt-lg-0">Logout</button>
                        </form>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm ms-lg-2 mt-2 mt-lg-0" href="{{ route('register') }}">Register</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="app-footer text-center py-4">
        Training Center &copy; {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            var btn = document.getElementById('themeToggle');
            if (!btn) return;

            function paint() {
                var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                btn.textContent = dark ? '☀️' : '🌙';
            }

            btn.addEventListener('click', function() {
                var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                document.documentElement.setAttribute('data-bs-theme', dark ? 'light' : 'dark');
                localStorage.setItem('theme', dark ? 'light' : 'dark');
                paint();
            });

            paint();
        })();
    </script>
</body>

</html>
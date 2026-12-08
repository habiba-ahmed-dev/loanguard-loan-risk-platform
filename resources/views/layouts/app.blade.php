<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LoanIQ — Credit Risk Assessment')</title>

    {{-- Google Fonts: Syne (display) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ── Design Tokens ────────────────────────────────────────────────── */
        :root {
            --clr-bg:          #0a0e1a;
            --clr-surface:     #111827;
            --clr-surface-2:   #1a2236;
            --clr-border:      #1e2d47;
            --clr-accent:      #3b82f6;
            --clr-accent-glow: rgba(59, 130, 246, 0.25);
            --clr-green:       #22c55e;
            --clr-amber:       #f59e0b;
            --clr-red:         #ef4444;
            --clr-text:        #e2e8f0;
            --clr-muted:       #64748b;
            --font-display:    'Syne', sans-serif;
            --font-body:       'DM Sans', sans-serif;
            --radius:          12px;
            --radius-lg:       20px;
            --shadow:          0 4px 24px rgba(0,0,0,0.4);
        }

        /* ── Base ─────────────────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background: var(--clr-bg);
            color: var(--clr-text);
            min-height: 100vh;
            margin: 0;
            background-image:
                radial-gradient(ellipse 80% 50% at 20% -10%, rgba(59,130,246,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 110%, rgba(139,92,246,0.08) 0%, transparent 60%);
        }

        /* ── Navigation ───────────────────────────────────────────────────── */
        .navbar-custom {
            background: rgba(10, 14, 26, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--clr-border);
            padding: 1rem 0;
        }

        .navbar-brand-text {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #60a5fa, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link-custom {
            color: var(--clr-muted) !important;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.01em;
            transition: color 0.2s;
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            border-radius: 8px;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--clr-text) !important;
            background: var(--clr-surface-2);
        }

        /* ── Card ─────────────────────────────────────────────────────────── */
        .card-dark {
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }

        /* ── Stat Cards ───────────────────────────────────────────────────── */
        .stat-card {
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        .stat-number {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.8rem;
            color: var(--clr-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 0.3rem;
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }

        /* ── Badges ───────────────────────────────────────────────────────── */
        .badge-approved    { background: rgba(34,197,94,0.15);  color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }
        .badge-rejected    { background: rgba(239,68,68,0.15);  color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .badge-review      { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .badge-low         { background: rgba(34,197,94,0.15);  color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }
        .badge-medium      { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .badge-high        { background: rgba(239,68,68,0.15);  color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .badge-custom {
            padding: 0.3em 0.75em;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        /* ── Form Controls ────────────────────────────────────────────────── */
        .form-label-custom {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--clr-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 0.4rem;
        }

        .form-control-dark,
        .form-select-dark {
            background: var(--clr-surface-2);
            border: 1px solid var(--clr-border);
            color: var(--clr-text);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            font-family: var(--font-body);
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control-dark:focus,
        .form-select-dark:focus {
            background: var(--clr-surface-2);
            border-color: var(--clr-accent);
            box-shadow: 0 0 0 3px var(--clr-accent-glow);
            color: var(--clr-text);
            outline: none;
        }

        .form-control-dark::placeholder { color: #334155; }

        .form-control-dark.is-invalid,
        .form-select-dark.is-invalid {
            border-color: var(--clr-red);
        }

        /* ── Buttons ──────────────────────────────────────────────────────── */
        .btn-primary-custom {
            background: var(--clr-accent);
            border: none;
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1rem;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            letter-spacing: 0.02em;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(59,130,246,0.35);
        }
        .btn-primary-custom:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59,130,246,0.45);
            color: #fff;
        }

        /* ── Table ────────────────────────────────────────────────────────── */
        .table-dark-custom {
            color: var(--clr-text);
            border-color: var(--clr-border);
        }
        .table-dark-custom th {
            background: var(--clr-surface-2);
            color: var(--clr-muted);
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-color: var(--clr-border);
            padding: 0.9rem 1rem;
        }
        .table-dark-custom td {
            border-color: var(--clr-border);
            padding: 0.85rem 1rem;
            vertical-align: middle;
            font-size: 0.9rem;
        }
        .table-dark-custom tbody tr {
            transition: background 0.15s;
        }
        .table-dark-custom tbody tr:hover {
            background: var(--clr-surface-2);
        }

        /* ── Section heading ─────────────────────────────────────────────── */
        .section-heading {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.01em;
            color: var(--clr-text);
        }

        /* ── Risk Score Bar ───────────────────────────────────────────────── */
        .risk-bar {
            height: 8px;
            border-radius: 99px;
            background: var(--clr-border);
            overflow: hidden;
        }
        .risk-bar-fill {
            height: 100%;
            border-radius: 99px;
            transition: width 0.8s ease;
        }

        /* ── Misc ─────────────────────────────────────────────────────────── */
        .text-accent  { color: var(--clr-accent); }
        .text-green   { color: var(--clr-green); }
        .text-amber   { color: var(--clr-amber); }
        .text-red     { color: var(--clr-red); }
        .text-muted-custom { color: var(--clr-muted) !important; }
        .border-custom { border-color: var(--clr-border) !important; }
        .bg-surface   { background: var(--clr-surface); }
        .bg-surface-2 { background: var(--clr-surface-2); }

        .divider-section {
            border: none;
            border-top: 1px solid var(--clr-border);
            margin: 2rem 0 1.5rem;
        }

        .font-display { font-family: var(--font-display); }

        /* ── Pagination ───────────────────────────────────────────────────── */
        .page-link {
            background: var(--clr-surface-2);
            border-color: var(--clr-border);
            color: var(--clr-muted);
        }
        .page-link:hover {
            background: var(--clr-border);
            color: var(--clr-text);
            border-color: var(--clr-border);
        }
        .page-item.active .page-link {
            background: var(--clr-accent);
            border-color: var(--clr-accent);
            color: #fff;
        }

        /* ── Fade-in animation ────────────────────────────────────────────── */
        .fade-up {
            animation: fadeUp 0.5s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Navigation Bar ─────────────────────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        {{-- Brand --}}
        <a class="navbar-brand text-decoration-none" href="{{ route('loan.form') }}">
            <i class="bi bi-shield-check me-2" style="color: #60a5fa;"></i>
            <span class="navbar-brand-text">LoanIQ</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list" style="color: var(--clr-text); font-size: 1.4rem;"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('/') ? 'active' : '' }}"
                       href="{{ route('loan.form') }}">
                        <i class="bi bi-file-earmark-text me-1"></i> Apply
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <i class="bi bi-bar-chart-line me-1"></i> Dashboard
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ── Main Content ────────────────────────────────────────────────────────── --}}
<main class="py-4">
    @yield('content')
</main>

{{-- ── Footer ──────────────────────────────────────────────────────────────── --}}
<footer class="py-4 mt-4" style="border-top: 1px solid var(--clr-border);">
    <div class="container text-center">
        <span style="color: var(--clr-muted); font-size: 0.82rem;">
            &copy; {{ date('Y') }} LoanIQ &mdash; Credit Risk Assessment Platform &mdash; Graduation Project
        </span>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>

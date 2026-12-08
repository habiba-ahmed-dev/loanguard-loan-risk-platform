@extends('layouts.app')

@section('title', 'Dashboard — LoanIQ')

@push('styles')
<style>
    .chart-wrapper {
        position: relative;
        height: 260px;
    }
    .filter-select {
        background: var(--clr-surface-2);
        border: 1px solid var(--clr-border);
        color: var(--clr-text);
        border-radius: 8px;
        padding: 0.45rem 0.9rem;
        font-size: 0.85rem;
        font-family: var(--font-body);
        cursor: pointer;
        transition: border-color 0.2s;
    }
    .filter-select:focus {
        outline: none;
        border-color: var(--clr-accent);
        box-shadow: 0 0 0 3px var(--clr-accent-glow);
    }
    .empty-state {
        padding: 3rem;
        text-align: center;
        color: var(--clr-muted);
    }
    .empty-state i { font-size: 2.5rem; margin-bottom: 1rem; display: block; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- ── Dashboard Header ─────────────────────────────────────────────────── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <div>
            <h1 class="font-display fw-bold mb-1" style="font-size: 1.8rem; letter-spacing: -0.02em;">
                Analytics Dashboard
            </h1>
            <p class="mb-0" style="color: var(--clr-muted); font-size: 0.88rem;">
                Real-time overview of all loan applications
            </p>
        </div>
        <a href="{{ route('loan.form') }}" class="btn btn-primary-custom" style="font-size: 0.88rem; padding: 0.6rem 1.3rem;">
            <i class="bi bi-plus-lg me-1"></i> New Application
        </a>
    </div>

    {{-- ── Summary Stats ────────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">

        {{-- Total --}}
        <div class="col-6 col-lg-3 fade-up" style="animation-delay: 0.05s">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-number text-accent">{{ number_format($totalApplications) }}</div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                    <div class="stat-icon" style="background: rgba(59,130,246,0.12);">
                        <i class="bi bi-collection-fill" style="color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Approved --}}
        <div class="col-6 col-lg-3 fade-up" style="animation-delay: 0.1s">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-number text-green">{{ number_format($approvedCount) }}</div>
                        <div class="stat-label">Approved</div>
                    </div>
                    <div class="stat-icon" style="background: rgba(34,197,94,0.12);">
                        <i class="bi bi-check-circle-fill" style="color: #4ade80;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rejected --}}
        <div class="col-6 col-lg-3 fade-up" style="animation-delay: 0.15s">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-number text-red">{{ number_format($rejectedCount) }}</div>
                        <div class="stat-label">Rejected</div>
                    </div>
                    <div class="stat-icon" style="background: rgba(239,68,68,0.12);">
                        <i class="bi bi-x-circle-fill" style="color: #f87171;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Avg Risk Score --}}
        <div class="col-6 col-lg-3 fade-up" style="animation-delay: 0.2s">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-number" style="color: #fbbf24;">{{ number_format($averageRiskScore, 1) }}</div>
                        <div class="stat-label">Avg Risk Score</div>
                    </div>
                    <div class="stat-icon" style="background: rgba(245,158,11,0.12);">
                        <i class="bi bi-activity" style="color: #fbbf24;"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Charts Row ───────────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">

        {{-- Pie Chart: Decision Distribution --}}
        <div class="col-lg-5 fade-up" style="animation-delay: 0.25s">
            <div class="card-dark p-4 h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="stat-icon" style="background: rgba(99,102,241,0.12);">
                        <i class="bi bi-pie-chart-fill" style="color: #818cf8;"></i>
                    </div>
                    <span class="section-heading">Decision Distribution</span>
                </div>

                @if($totalApplications > 0)
                    <div class="chart-wrapper">
                        <canvas id="decisionPieChart"></canvas>
                    </div>
                    {{-- Legend --}}
                    <div class="d-flex justify-content-center gap-3 mt-3" style="font-size: 0.82rem;">
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#22c55e;margin-right:5px;"></span>Approved</span>
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#f59e0b;margin-right:5px;"></span>Needs Review</span>
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#ef4444;margin-right:5px;"></span>Rejected</span>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-pie-chart"></i>
                        No data yet — submit applications to see chart.
                    </div>
                @endif
            </div>
        </div>

        {{-- Bar Chart: Risk Distribution --}}
        <div class="col-lg-7 fade-up" style="animation-delay: 0.3s">
            <div class="card-dark p-4 h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="stat-icon" style="background: rgba(59,130,246,0.12);">
                        <i class="bi bi-bar-chart-fill" style="color: #60a5fa;"></i>
                    </div>
                    <span class="section-heading">Risk Level Distribution</span>
                </div>

                @if($totalApplications > 0)
                    <div class="chart-wrapper">
                        <canvas id="riskBarChart"></canvas>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-bar-chart"></i>
                        No data yet — submit applications to see chart.
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ── Applications Table ───────────────────────────────────────────────── --}}
    <div class="card-dark p-4 fade-up" style="animation-delay: 0.35s">

        {{-- Table Header + Filters --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-2">
                <div class="stat-icon" style="background: rgba(59,130,246,0.12);">
                    <i class="bi bi-table" style="color: #60a5fa;"></i>
                </div>
                <span class="section-heading">All Applications</span>
                <span class="badge-custom badge-approved ms-2">
                    {{ $applications->total() }} record{{ $applications->total() != 1 ? 's' : '' }}
                </span>
            </div>

            {{-- Filters Form --}}
            <form method="GET" action="{{ route('dashboard') }}"
                  class="d-flex flex-wrap gap-2 align-items-center">

                <select name="decision" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Decisions</option>
                    <option value="approved"     {{ request('decision') === 'approved'     ? 'selected' : '' }}>Approved</option>
                    <option value="needs_review" {{ request('decision') === 'needs_review' ? 'selected' : '' }}>Needs Review</option>
                    <option value="rejected"     {{ request('decision') === 'rejected'     ? 'selected' : '' }}>Rejected</option>
                </select>

                <select name="risk_level" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Risk Levels</option>
                    <option value="low"    {{ request('risk_level') === 'low'    ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('risk_level') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high"   {{ request('risk_level') === 'high'   ? 'selected' : '' }}>High</option>
                </select>

                @if(request('decision') || request('risk_level'))
                    <a href="{{ route('dashboard') }}"
                       style="font-size: 0.82rem; color: var(--clr-muted); text-decoration: none; padding: 0.45rem 0.7rem; border-radius: 8px; border: 1px solid var(--clr-border);">
                        <i class="bi bi-x me-1"></i>Clear
                    </a>
                @endif

            </form>
        </div>

        {{-- Table --}}
        @if($applications->count() > 0)
        <div class="table-responsive">
            <table class="table table-dark-custom mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Job Title</th>
                        <th>Monthly Income</th>
                        <th>Credit Score</th>
                        <th>DTI Ratio</th>
                        <th>Risk Score</th>
                        <th>Risk Level</th>
                        <th>Decision</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                    <tr>
                        <td style="color: var(--clr-muted); font-size: 0.8rem;">{{ $app->id }}</td>
                        <td>
                            <div style="font-weight: 500;">{{ $app->name }}</div>
                            <div style="font-size: 0.78rem; color: var(--clr-muted);">{{ $app->age }} yrs</div>
                        </td>
                        <td style="color: var(--clr-muted); font-size: 0.87rem;">{{ $app->job_title }}</td>
                        <td>${{ number_format($app->monthly_income, 0) }}</td>
                        <td>
                            <span style="font-weight: 600; color:
                                {{ $app->credit_score >= 740 ? '#4ade80' : ($app->credit_score >= 580 ? '#fbbf24' : '#f87171') }};">
                                {{ $app->credit_score }}
                            </span>
                        </td>
                        <td>{{ number_format($app->dti_ratio, 1) }}%</td>
                        <td>
                            <div style="font-weight: 600; color:
                                {{ $app->risk_level === 'low' ? '#4ade80' : ($app->risk_level === 'medium' ? '#fbbf24' : '#f87171') }};">
                                {{ number_format($app->risk_score, 1) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge-custom
                                {{ $app->risk_level === 'low' ? 'badge-low' : ($app->risk_level === 'medium' ? 'badge-medium' : 'badge-high') }}">
                                {{ ucfirst($app->risk_level) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-custom
                                {{ $app->decision === 'approved' ? 'badge-approved' : ($app->decision === 'needs_review' ? 'badge-review' : 'badge-rejected') }}">
                                {{ $app->decision_label }}
                            </span>
                        </td>
                        <td style="color: var(--clr-muted); font-size: 0.82rem; white-space: nowrap;">
                            {{ $app->created_at->format('M j, Y') }}<br>
                            <span style="font-size: 0.75rem;">{{ $app->created_at->format('H:i') }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($applications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $applications->links('pagination::bootstrap-5') }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <div style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">No applications found</div>
            <div style="font-size: 0.87rem;">
                @if(request('decision') || request('risk_level'))
                    Try clearing your filters, or
                @endif
                <a href="{{ route('loan.form') }}" class="text-accent">submit a new application</a>.
            </div>
        </div>
        @endif

    </div>

</div>
@endsection

@push('scripts')
{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
    // ── Shared Chart.js defaults ────────────────────────────────────────────
    Chart.defaults.color = '#64748b';
    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.font.size   = 12;

    // ── 1. Pie Chart: Decision Distribution ───────────────────────────────
    @if($totalApplications > 0)
    const pieCtx = document.getElementById('decisionPieChart');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($decisionChart['labels']) !!},
                datasets: [{
                    data:            {!! json_encode($decisionChart['data']) !!},
                    backgroundColor: {!! json_encode($decisionChart['colors']) !!},
                    borderColor:     '#111827',
                    borderWidth:     3,
                    hoverBorderColor:'#0a0e1a',
                    hoverBorderWidth: 4,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a2236',
                        borderColor: '#1e2d47',
                        borderWidth: 1,
                        titleColor: '#e2e8f0',
                        bodyColor: '#94a3b8',
                        padding: 12,
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.raw} (${Math.round(ctx.raw / ctx.dataset.data.reduce((a,b) => a+b, 0) * 100)}%)`,
                        }
                    },
                },
            },
        });
    }

    // ── 2. Bar Chart: Risk Distribution ────────────────────────────────────
    const barCtx = document.getElementById('riskBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($riskChart['labels']) !!},
                datasets: [{
                    label: 'Applications',
                    data:  {!! json_encode($riskChart['data']) !!},
                    backgroundColor: {!! json_encode($riskChart['colors']) !!},
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 80,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a2236',
                        borderColor: '#1e2d47',
                        borderWidth: 1,
                        titleColor: '#e2e8f0',
                        bodyColor: '#94a3b8',
                        padding: 12,
                    },
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(30,45,71,0.5)' },
                        ticks: { color: '#64748b' },
                    },
                    y: {
                        grid: { color: 'rgba(30,45,71,0.5)' },
                        ticks: { color: '#64748b', stepSize: 1 },
                        beginAtZero: true,
                    },
                },
            },
        });
    }
    @endif
</script>
@endpush

@extends('layouts.app')

@section('title', 'Assessment Result — LoanIQ')

@section('content')
<div class="container py-4">

    {{-- ── Decision Banner ─────────────────────────────────────────────────── --}}
    @php
        $decisionConfig = match($application->decision) {
            'approved'     => ['icon' => 'bi-patch-check-fill', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,0.08)', 'border' => 'rgba(34,197,94,0.25)', 'label' => 'Approved'],
            'needs_review' => ['icon' => 'bi-exclamation-circle-fill', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.08)', 'border' => 'rgba(245,158,11,0.25)', 'label' => 'Needs Review'],
            'rejected'     => ['icon' => 'bi-x-circle-fill', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,0.08)', 'border' => 'rgba(239,68,68,0.25)', 'label' => 'Rejected'],
            default        => ['icon' => 'bi-question-circle', 'color' => '#64748b', 'bg' => 'rgba(100,116,139,0.08)', 'border' => 'rgba(100,116,139,0.25)', 'label' => 'Unknown'],
        };
        $riskConfig = match($application->risk_level) {
            'low'    => ['color' => '#22c55e', 'fill' => '#22c55e'],
            'medium' => ['color' => '#f59e0b', 'fill' => '#f59e0b'],
            'high'   => ['color' => '#ef4444', 'fill' => '#ef4444'],
            default  => ['color' => '#64748b', 'fill' => '#64748b'],
        };
    @endphp

    <div class="row justify-content-center mb-4 fade-up">
        <div class="col-lg-9">

            {{-- Decision Card --}}
            <div class="card-dark p-4 p-md-5 mb-4 text-center"
                 style="border-color: {{ $decisionConfig['border'] }}; background: {{ $decisionConfig['bg'] }};">

                <i class="bi {{ $decisionConfig['icon'] }} mb-3"
                   style="font-size: 3.5rem; color: {{ $decisionConfig['color'] }};"></i>

                <h1 class="font-display fw-bold mb-2" style="font-size: 2.2rem; color: {{ $decisionConfig['color'] }};">
                    {{ $decisionConfig['label'] }}
                </h1>

                <p class="mb-3" style="color: var(--clr-muted); font-size: 0.95rem;">
                    Application #{{ $application->id }} &nbsp;&bull;&nbsp;
                    Submitted {{ $application->created_at->format('M j, Y \a\t H:i') }}
                </p>

                {{-- Decision explanation --}}
                @if($application->decision === 'approved')
                    <div class="mx-auto p-3 rounded-3" style="background: rgba(34,197,94,0.1); max-width: 500px; font-size: 0.9rem; line-height: 1.6;">
                        <strong>Congratulations, {{ $application->name }}!</strong><br>
                        Your application meets our lending criteria. A representative will be in touch to finalise the terms.
                    </div>
                @elseif($application->decision === 'needs_review')
                    <div class="mx-auto p-3 rounded-3" style="background: rgba(245,158,11,0.1); max-width: 500px; font-size: 0.9rem; line-height: 1.6;">
                        <strong>Manual review required.</strong><br>
                        Your application falls within our borderline range and requires additional human review before a final decision is made.
                    </div>
                @else
                    <div class="mx-auto p-3 rounded-3" style="background: rgba(239,68,68,0.1); max-width: 500px; font-size: 0.9rem; line-height: 1.6;">
                        <strong>Application not approved at this time.</strong><br>
                        Based on your risk profile, we are unable to proceed. You may reapply after improving your credit profile.
                    </div>
                @endif
            </div>

            {{-- ── Risk Metrics Row ──────────────────────────────────────── --}}
            <div class="row g-3 mb-4">

                {{-- Risk Score --}}
                <div class="col-md-4">
                    <div class="card-dark p-4 h-100 text-center fade-up" style="animation-delay: 0.1s">
                        <div class="stat-label mb-2">Risk Score</div>
                        <div class="stat-number mb-2" style="color: {{ $riskConfig['color'] }};">
                            {{ number_format($application->risk_score, 1) }}
                            <span style="font-size: 1rem; color: var(--clr-muted);">/100</span>
                        </div>
                        <div class="risk-bar mt-2">
                            <div class="risk-bar-fill"
                                 style="width: {{ $application->risk_score }}%; background: {{ $riskConfig['fill'] }};"></div>
                        </div>
                        <div class="mt-2" style="font-size: 0.82rem; color: var(--clr-muted);">
                            Higher = riskier
                        </div>
                    </div>
                </div>

                {{-- DTI Ratio --}}
                <div class="col-md-4">
                    <div class="card-dark p-4 h-100 text-center fade-up" style="animation-delay: 0.15s">
                        <div class="stat-label mb-2">Debt-to-Income Ratio</div>
                        <div class="stat-number mb-2"
                             style="color: {{ $application->dti_ratio > 43 ? '#ef4444' : ($application->dti_ratio > 36 ? '#f59e0b' : '#22c55e') }};">
                            {{ number_format($application->dti_ratio, 1) }}<span style="font-size: 1rem; color: var(--clr-muted);">%</span>
                        </div>
                        <div style="font-size: 0.82rem; color: var(--clr-muted); line-height: 1.5;">
                            <em>Ideal: ≤ 36%</em><br>
                            Monthly debt / Monthly income
                        </div>
                    </div>
                </div>

                {{-- Risk Level --}}
                <div class="col-md-4">
                    <div class="card-dark p-4 h-100 text-center fade-up" style="animation-delay: 0.2s">
                        <div class="stat-label mb-2">Risk Level</div>
                        <div class="stat-number mb-2" style="color: {{ $riskConfig['color'] }}; text-transform: capitalize;">
                            {{ $application->risk_level }}
                        </div>
                        <div style="font-size: 0.82rem; color: var(--clr-muted); line-height: 1.5;">
                            Low: 0–35 &bull; Medium: 36–65<br>High: 66–100
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Submitted Details ─────────────────────────────────────── --}}
            <div class="card-dark p-4 fade-up" style="animation-delay: 0.25s">
                <h5 class="section-heading mb-4">
                    <i class="bi bi-clipboard-data me-2 text-accent"></i>
                    Application Details
                </h5>

                <div class="row g-3">

                    {{-- Personal --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: var(--clr-surface-2); border: 1px solid var(--clr-border);">
                            <div class="stat-label mb-3">👤 Applicant</div>
                            @include('loan._detail_row', ['label' => 'Name',       'value' => $application->name])
                            @include('loan._detail_row', ['label' => 'Age',        'value' => $application->age . ' years'])
                            @include('loan._detail_row', ['label' => 'Job Title',  'value' => $application->job_title])
                            @include('loan._detail_row', ['label' => 'Employment', 'value' => $application->employment_type_label, 'last' => true])
                        </div>
                    </div>

                    {{-- Financial --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: var(--clr-surface-2); border: 1px solid var(--clr-border);">
                            <div class="stat-label mb-3">💰 Finances</div>
                            @include('loan._detail_row', ['label' => 'Monthly Income',   'value' => '$' . number_format($application->monthly_income, 2)])
                            @include('loan._detail_row', ['label' => 'Monthly Debt',     'value' => '$' . number_format($application->monthly_debt, 2)])
                            @include('loan._detail_row', ['label' => 'Credit Score',     'value' => $application->credit_score])
                            @include('loan._detail_row', ['label' => 'Collateral',       'value' => ucfirst($application->collateral), 'last' => true])
                        </div>
                    </div>

                    {{-- Loan --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: var(--clr-surface-2); border: 1px solid var(--clr-border);">
                            <div class="stat-label mb-3">🏦 Loan Request</div>
                            @include('loan._detail_row', ['label' => 'Requested Amount', 'value' => '$' . number_format($application->loan_amount, 2)])
                            @include('loan._detail_row', ['label' => 'Duration',         'value' => $application->loan_duration . ' months', 'last' => true])
                        </div>
                    </div>

                    {{-- Employment --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: var(--clr-surface-2); border: 1px solid var(--clr-border);">
                            <div class="stat-label mb-3">💼 Employment</div>
                            @include('loan._detail_row', ['label' => 'Years in Job',      'value' => $application->years_in_job . ' years'])
                            @include('loan._detail_row', ['label' => 'Income Stability',  'value' => ucfirst($application->income_stability), 'last' => true])
                        </div>
                    </div>

                </div>
            </div>

            {{-- ── Action Buttons ────────────────────────────────────────── --}}
            <div class="d-flex gap-3 mt-4 fade-up" style="animation-delay: 0.3s">
                <a href="{{ route('loan.form') }}" class="btn btn-primary-custom">
                    <i class="bi bi-arrow-left me-2"></i> New Application
                </a>
                <a href="{{ route('dashboard') }}" class="btn"
                   style="background: var(--clr-surface-2); border: 1px solid var(--clr-border); color: var(--clr-text); border-radius: 10px; padding: 0.8rem 1.5rem; font-weight: 600;">
                    <i class="bi bi-bar-chart-line me-2"></i> View Dashboard
                </a>
            </div>

        </div>
    </div>

</div>
@endsection

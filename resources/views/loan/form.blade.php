@extends('layouts.app')

@section('title', 'Apply for a Loan — LoanIQ')

@section('content')
<div class="container py-4">

    {{-- ── Page Header ──────────────────────────────────────────────────────── --}}
    <div class="row justify-content-center mb-4 fade-up">
        <div class="col-lg-8 text-center">
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill"
                 style="background: rgba(59,130,246,0.12); border: 1px solid rgba(59,130,246,0.2);">
                <i class="bi bi-cpu text-accent" style="font-size: 0.85rem;"></i>
                <span style="font-size: 0.8rem; color: #93c5fd; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase;">
                    AI-Powered Risk Engine
                </span>
            </div>
            <h1 class="font-display fw-800 mb-2" style="font-size: 2.4rem; letter-spacing: -0.03em; line-height: 1.2;">
                Loan Eligibility<br>
                <span style="background: linear-gradient(135deg, #60a5fa, #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    & Credit Assessment
                </span>
            </h1>
            <p class="mb-0" style="color: var(--clr-muted); max-width: 460px; margin: 0 auto; font-size: 0.95rem; line-height: 1.6;">
                Complete the form below. Our engine calculates your risk profile instantly
                and renders a data-driven lending decision.
            </p>
        </div>
    </div>

    {{-- ── Validation Error Alert ───────────────────────────────────────────── --}}
    @if($errors->any())
        <div class="row justify-content-center mb-3">
            <div class="col-lg-9">
                <div class="p-3 rounded-3" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-exclamation-triangle-fill text-red"></i>
                        <strong style="font-size: 0.9rem;">Please correct the following errors:</strong>
                    </div>
                    <ul class="mb-0 ps-3" style="font-size: 0.87rem; color: #fca5a5;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Application Form ────────────────────────────────────────────────── --}}
    <form action="{{ route('loan.evaluate') }}" method="POST" novalidate>
        @csrf

        <div class="row justify-content-center g-3">

            {{-- ── Left Column ───────────────────────────────────────────── --}}
            <div class="col-lg-5">

                {{-- Personal Information --}}
                <div class="card-dark p-4 mb-3 fade-up" style="animation-delay: 0.05s">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="stat-icon" style="background: rgba(99,102,241,0.15);">
                            <i class="bi bi-person-fill" style="color: #818cf8;"></i>
                        </div>
                        <span class="section-heading">Personal Information</span>
                    </div>

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Full Name</label>
                        <input type="text" name="name"
                               class="form-control form-control-dark @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="John Smith">
                        @error('name') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Age --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Age</label>
                        <input type="number" name="age"
                               class="form-control form-control-dark @error('age') is-invalid @enderror"
                               value="{{ old('age') }}"
                               placeholder="30" min="18" max="80">
                        @error('age') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Job Title --}}
                    <div class="mb-0">
                        <label class="form-label-custom">Job Title</label>
                        <input type="text" name="job_title"
                               class="form-control form-control-dark @error('job_title') is-invalid @enderror"
                               value="{{ old('job_title') }}"
                               placeholder="Software Engineer">
                        @error('job_title') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Employment Details --}}
                <div class="card-dark p-4 mb-3 fade-up" style="animation-delay: 0.1s">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="stat-icon" style="background: rgba(34,197,94,0.12);">
                            <i class="bi bi-briefcase-fill" style="color: #4ade80;"></i>
                        </div>
                        <span class="section-heading">Employment Details</span>
                    </div>

                    {{-- Employment Type --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Employment Type</label>
                        <select name="employment_type"
                                class="form-select form-select-dark @error('employment_type') is-invalid @enderror">
                            <option value="" disabled {{ old('employment_type') ? '' : 'selected' }}>Select type…</option>
                            <option value="full_time"     {{ old('employment_type') == 'full_time'     ? 'selected' : '' }}>Full-Time</option>
                            <option value="part_time"     {{ old('employment_type') == 'part_time'     ? 'selected' : '' }}>Part-Time</option>
                            <option value="self_employed" {{ old('employment_type') == 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                            <option value="unemployed"    {{ old('employment_type') == 'unemployed'    ? 'selected' : '' }}>Unemployed</option>
                            <option value="retired"       {{ old('employment_type') == 'retired'       ? 'selected' : '' }}>Retired</option>
                        </select>
                        @error('employment_type') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Years in Job --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Years in Current Job</label>
                        <input type="number" name="years_in_job" step="0.5"
                               class="form-control form-control-dark @error('years_in_job') is-invalid @enderror"
                               value="{{ old('years_in_job') }}"
                               placeholder="3.5" min="0" max="50">
                        @error('years_in_job') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Income Stability --}}
                    <div class="mb-0">
                        <label class="form-label-custom">Income Stability</label>
                        <select name="income_stability"
                                class="form-select form-select-dark @error('income_stability') is-invalid @enderror">
                            <option value="" disabled {{ old('income_stability') ? '' : 'selected' }}>Select stability…</option>
                            <option value="stable"   {{ old('income_stability') == 'stable'   ? 'selected' : '' }}>Stable (consistent monthly income)</option>
                            <option value="moderate" {{ old('income_stability') == 'moderate' ? 'selected' : '' }}>Moderate (some variation)</option>
                            <option value="unstable" {{ old('income_stability') == 'unstable' ? 'selected' : '' }}>Unstable (irregular income)</option>
                        </select>
                        @error('income_stability') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

            </div>

            {{-- ── Right Column ──────────────────────────────────────────── --}}
            <div class="col-lg-5">

                {{-- Financial Profile --}}
                <div class="card-dark p-4 mb-3 fade-up" style="animation-delay: 0.15s">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="stat-icon" style="background: rgba(245,158,11,0.12);">
                            <i class="bi bi-cash-stack" style="color: #fbbf24;"></i>
                        </div>
                        <span class="section-heading">Financial Profile</span>
                    </div>

                    {{-- Monthly Income --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Monthly Income ($)</label>
                        <input type="number" name="monthly_income" step="0.01"
                               class="form-control form-control-dark @error('monthly_income') is-invalid @enderror"
                               value="{{ old('monthly_income') }}"
                               placeholder="5000.00" min="0">
                        @error('monthly_income') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Monthly Debt --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Existing Monthly Debt ($)</label>
                        <input type="number" name="monthly_debt" step="0.01"
                               class="form-control form-control-dark @error('monthly_debt') is-invalid @enderror"
                               value="{{ old('monthly_debt') }}"
                               placeholder="800.00" min="0">
                        <div style="font-size: 0.78rem; color: var(--clr-muted); margin-top: 0.3rem;">
                            Total of all existing loan/credit card payments
                        </div>
                        @error('monthly_debt') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Credit Score --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Credit Score (300–850)</label>
                        <input type="number" name="credit_score"
                               class="form-control form-control-dark @error('credit_score') is-invalid @enderror"
                               value="{{ old('credit_score') }}"
                               placeholder="720" min="300" max="850">
                        @error('credit_score') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Collateral --}}
                    <div class="mb-0">
                        <label class="form-label-custom">Collateral Available?</label>
                        <select name="collateral"
                                class="form-select form-select-dark @error('collateral') is-invalid @enderror">
                            <option value="" disabled {{ old('collateral') ? '' : 'selected' }}>Select…</option>
                            <option value="yes" {{ old('collateral') == 'yes' ? 'selected' : '' }}>Yes — I have collateral</option>
                            <option value="no"  {{ old('collateral') == 'no'  ? 'selected' : '' }}>No — unsecured loan</option>
                        </select>
                        @error('collateral') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Loan Details --}}
                <div class="card-dark p-4 mb-3 fade-up" style="animation-delay: 0.2s">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="stat-icon" style="background: rgba(59,130,246,0.12);">
                            <i class="bi bi-bank" style="color: #60a5fa;"></i>
                        </div>
                        <span class="section-heading">Loan Request</span>
                    </div>

                    {{-- Loan Amount --}}
                    <div class="mb-3">
                        <label class="form-label-custom">Requested Loan Amount ($)</label>
                        <input type="number" name="loan_amount" step="0.01"
                               class="form-control form-control-dark @error('loan_amount') is-invalid @enderror"
                               value="{{ old('loan_amount') }}"
                               placeholder="25000.00" min="1000">
                        @error('loan_amount') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    {{-- Loan Duration --}}
                    <div class="mb-0">
                        <label class="form-label-custom">Loan Duration (months)</label>
                        <input type="number" name="loan_duration"
                               class="form-control form-control-dark @error('loan_duration') is-invalid @enderror"
                               value="{{ old('loan_duration') }}"
                               placeholder="36" min="3" max="360">
                        <div style="font-size: 0.78rem; color: var(--clr-muted); margin-top: 0.3rem;">
                            Min: 3 months &nbsp;|&nbsp; Max: 360 months (30 years)
                        </div>
                        @error('loan_duration') <div class="invalid-feedback" style="color: #f87171; font-size: 0.82rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

            </div>

            {{-- ── Submit Row ────────────────────────────────────────────── --}}
            <div class="col-lg-10">
                <div class="card-dark p-4 fade-up" style="animation-delay: 0.25s; background: rgba(59,130,246,0.04); border-color: rgba(59,130,246,0.2);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <p class="mb-0" style="font-size: 0.85rem; color: var(--clr-muted); line-height: 1.6;">
                                <i class="bi bi-info-circle me-1"></i>
                                By submitting this application, you confirm the information is accurate.
                                Your application will be saved and assessed in real time.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="bi bi-lightning-charge-fill me-2"></i>
                                Run Assessment
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

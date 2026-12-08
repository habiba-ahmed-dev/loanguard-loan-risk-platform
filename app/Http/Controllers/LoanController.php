<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Services\RiskEngine;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * LoanController
 *
 * Handles the public-facing loan eligibility flow:
 *  GET  /           → Show the loan application form
 *  POST /evaluate   → Validate, process risk, persist, show result
 */
class LoanController extends Controller
{
    /**
     * Inject the risk engine via constructor (dependency injection).
     */
    public function __construct(private RiskEngine $riskEngine) {}

    // ──────────────────────────────────────────────────────────────────────────
    // GET / — Show the application form
    // ──────────────────────────────────────────────────────────────────────────

    public function showForm(): View
    {
        return view('loan.form');
    }

    // ──────────────────────────────────────────────────────────────────────────
    // POST /evaluate — Validate → Assess risk → Save → Show result
    // ──────────────────────────────────────────────────────────────────────────

    public function evaluate(Request $request)
    {
        // ── 1. Validate all form inputs ────────────────────────────────────────
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'age'              => ['required', 'integer', 'min:18', 'max:80'],
            'job_title'        => ['required', 'string', 'max:100'],
            'employment_type'  => ['required', 'in:full_time,part_time,self_employed,unemployed,retired'],
            'years_in_job'     => ['required', 'numeric', 'min:0', 'max:50'],
            'income_stability' => ['required', 'in:stable,moderate,unstable'],
            'monthly_income'   => ['required', 'numeric', 'min:0'],
            'monthly_debt'     => ['required', 'numeric', 'min:0'],
            'credit_score'     => ['required', 'integer', 'min:300', 'max:850'],
            'collateral'       => ['required', 'in:yes,no'],
            'loan_amount'      => ['required', 'numeric', 'min:1000'],
            'loan_duration'    => ['required', 'integer', 'min:3', 'max:360'],
        ], [
            // Custom human-readable error messages
            'age.min'              => 'Applicants must be at least 18 years old.',
            'age.max'              => 'Maximum applicant age is 80.',
            'credit_score.min'     => 'Credit score must be between 300 and 850.',
            'credit_score.max'     => 'Credit score must be between 300 and 850.',
            'loan_amount.min'      => 'Minimum loan amount is $1,000.',
            'loan_duration.min'    => 'Minimum loan duration is 3 months.',
            'loan_duration.max'    => 'Maximum loan duration is 360 months (30 years).',
            'monthly_income.min'   => 'Monthly income cannot be negative.',
            'monthly_debt.min'     => 'Monthly debt cannot be negative.',
        ]);

        // ── 2. Run the risk assessment engine ────────────────────────────────
        $riskResult = $this->riskEngine->evaluate($validated);

        // ── 3. Persist the full application (inputs + risk results) ──────────
        //       All data is saved automatically here.
        $application = LoanApplication::create(array_merge($validated, $riskResult));

        // ── 4. Return the result view ─────────────────────────────────────────
        return view('loan.result', [
            'application' => $application,
        ]);
    }
}

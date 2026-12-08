<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * DashboardController
 *
 * Provides the admin analytics dashboard at GET /dashboard.
 * All statistics are calculated live from the database — no fake data.
 */
class DashboardController extends Controller
{
    /**
     * GET /dashboard
     *
     * Fetches statistics, chart data, and the (optionally filtered)
     * applications table, then renders the dashboard view.
     */
    public function index(Request $request): View
    {
        // ── 1. Summary statistics ─────────────────────────────────────────────
        $totalApplications = LoanApplication::count();
        $approvedCount     = LoanApplication::where('decision', 'approved')->count();
        $rejectedCount     = LoanApplication::where('decision', 'rejected')->count();
        $needsReviewCount  = LoanApplication::where('decision', 'needs_review')->count();
        $averageRiskScore  = LoanApplication::avg('risk_score') ?? 0;

        // ── 2. Chart data: Decision distribution (for Pie chart) ──────────────
        $decisionChart = [
            'labels' => ['Approved', 'Needs Review', 'Rejected'],
            'data'   => [$approvedCount, $needsReviewCount, $rejectedCount],
            'colors' => ['#22c55e', '#f59e0b', '#ef4444'],
        ];

        // ── 3. Chart data: Risk level distribution (for Bar chart) ────────────
        $lowRisk    = LoanApplication::where('risk_level', 'low')->count();
        $mediumRisk = LoanApplication::where('risk_level', 'medium')->count();
        $highRisk   = LoanApplication::where('risk_level', 'high')->count();

        $riskChart = [
            'labels' => ['Low Risk', 'Medium Risk', 'High Risk'],
            'data'   => [$lowRisk, $mediumRisk, $highRisk],
            'colors' => ['#22c55e', '#f59e0b', '#ef4444'],
        ];

        // ── 4. Filterable applications table ─────────────────────────────────
        $query = LoanApplication::query()->latest();

        // Filter by decision
        if ($request->filled('decision') && in_array($request->decision, ['approved', 'needs_review', 'rejected'])) {
            $query->where('decision', $request->decision);
        }

        // Filter by risk level
        if ($request->filled('risk_level') && in_array($request->risk_level, ['low', 'medium', 'high'])) {
            $query->where('risk_level', $request->risk_level);
        }

        // Paginate the table results (20 per page)
        $applications = $query->paginate(20)->withQueryString();

        return view('dashboard.index', compact(
            'totalApplications',
            'approvedCount',
            'rejectedCount',
            'needsReviewCount',
            'averageRiskScore',
            'decisionChart',
            'riskChart',
            'applications'
        ));
    }
}

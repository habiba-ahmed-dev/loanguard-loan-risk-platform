<?php

namespace App\Services;

/**
 * RiskEngine
 *
 * Core credit-risk assessment logic.
 * Takes validated loan application data and returns:
 *  - DTI ratio
 *  - Risk score (0–100, higher = riskier)
 *  - Risk level  (low / medium / high)
 *  - Decision    (approved / needs_review / rejected)
 *
 * ─── SCORING MODEL ────────────────────────────────────────────────────────────
 *  The risk score is built from five weighted factors (total weight = 100 pts):
 *
 *  Factor                Weight   Direction
 *  ──────────────────    ──────   ─────────────────────────────────────────────
 *  Credit Score          35 pts   Low score → high risk
 *  DTI Ratio             25 pts   High DTI  → high risk
 *  Income Stability      15 pts   Unstable  → high risk
 *  Collateral            15 pts   No collateral → high risk
 *  Employment / Tenure   10 pts   Unemployed / short tenure → high risk
 *
 *  Risk Level thresholds:
 *    0–35  → Low
 *   36–65  → Medium
 *   66–100 → High
 *
 *  Decision rules (applied in order):
 *    1. Credit score < 580                          → Rejected  (hard reject)
 *    2. DTI > 50 %                                  → Rejected  (hard reject)
 *    3. Risk score ≥ 66  (High risk)                → Rejected
 *    4. Risk score ≥ 36  (Medium risk)              → Needs Review
 *    5. Otherwise                                   → Approved
 */
class RiskEngine
{
    // ──────────────────────────────────────────────────────────────────────────
    // Public entry point
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Evaluate a loan application and return all computed risk fields.
     *
     * @param  array $data  Validated form data
     * @return array{dti_ratio: float, risk_score: float, risk_level: string, decision: string}
     */
    public function evaluate(array $data): array
    {
        // Step 1 – Debt-to-Income Ratio (DTI)
        // DTI = (Monthly Debt Payments / Gross Monthly Income) × 100
        $dtiRatio = $this->calculateDTI(
            (float) $data['monthly_debt'],
            (float) $data['monthly_income']
        );

        // Step 2 – Risk Score (0–100)
        $riskScore = $this->calculateRiskScore($data, $dtiRatio);

        // Step 3 – Risk Level
        $riskLevel = $this->classifyRiskLevel($riskScore);

        // Step 4 – Decision
        $decision = $this->makeDecision(
            $riskScore,
            $riskLevel,
            (int)   $data['credit_score'],
            $dtiRatio
        );

        return [
            'dti_ratio'  => round($dtiRatio, 2),
            'risk_score' => round($riskScore, 2),
            'risk_level' => $riskLevel,
            'decision'   => $decision,
        ];
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Step 1 – DTI
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Calculate Debt-to-Income ratio as a percentage.
     * If income is 0 (edge case), return 100 % (maximum risk).
     */
    private function calculateDTI(float $monthlyDebt, float $monthlyIncome): float
    {
        if ($monthlyIncome <= 0) {
            return 100.0;
        }
        return ($monthlyDebt / $monthlyIncome) * 100;
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Step 2 – Risk Score
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Build the composite risk score from five weighted sub-scores.
     * Each sub-score is already on a 0–(max weight) scale; we sum them.
     */
    private function calculateRiskScore(array $data, float $dtiRatio): float
    {
        $score = 0.0;

        // ── Factor 1: Credit Score (max 35 pts) ───────────────────────────────
        $score += $this->creditScoreRisk((int) $data['credit_score']);

        // ── Factor 2: DTI Ratio (max 25 pts) ──────────────────────────────────
        $score += $this->dtiRisk($dtiRatio);

        // ── Factor 3: Income Stability (max 15 pts) ───────────────────────────
        $score += $this->stabilityRisk($data['income_stability']);

        // ── Factor 4: Collateral (max 15 pts) ─────────────────────────────────
        $score += $this->collateralRisk($data['collateral']);

        // ── Factor 5: Employment type & tenure (max 10 pts) ───────────────────
        $score += $this->employmentRisk(
            $data['employment_type'],
            (float) $data['years_in_job']
        );

        // Clamp between 0 and 100
        return max(0.0, min(100.0, $score));
    }

    /**
     * Credit score sub-score (0–35 pts, lower credit = higher risk score).
     *
     * Tiers (FICO-inspired):
     *   800–850 → Exceptional  →  0  pts
     *   740–799 → Very Good    →  5  pts
     *   670–739 → Good         → 12  pts
     *   580–669 → Fair         → 22  pts
     *   300–579 → Poor         → 35  pts
     */
    private function creditScoreRisk(int $score): float
    {
        if ($score >= 800) return 0.0;
        if ($score >= 740) return 5.0;
        if ($score >= 670) return 12.0;
        if ($score >= 580) return 22.0;
        return 35.0; // < 580 → automatic reject territory
    }

    /**
     * DTI sub-score (0–25 pts, higher DTI = higher risk score).
     *
     *  DTI ≤ 20 %  →  0  pts (excellent)
     *  DTI ≤ 36 %  →  8  pts (acceptable)
     *  DTI ≤ 43 %  → 15  pts (borderline)
     *  DTI ≤ 50 %  → 20  pts (risky)
     *  DTI  > 50 % → 25  pts (danger zone → hard reject)
     */
    private function dtiRisk(float $dti): float
    {
        if ($dti <= 20) return 0.0;
        if ($dti <= 36) return 8.0;
        if ($dti <= 43) return 15.0;
        if ($dti <= 50) return 20.0;
        return 25.0;
    }

    /**
     * Income stability sub-score (0–15 pts).
     *
     *  stable   →  0 pts
     *  moderate →  7 pts
     *  unstable → 15 pts
     */
    private function stabilityRisk(string $stability): float
    {
        return match ($stability) {
            'stable'   => 0.0,
            'moderate' => 7.0,
            'unstable' => 15.0,
            default    => 7.0,
        };
    }

    /**
     * Collateral sub-score (0–15 pts).
     *
     *  yes →  0 pts  (secured loan = less risk)
     *  no  → 15 pts  (unsecured = more risk)
     */
    private function collateralRisk(string $collateral): float
    {
        return $collateral === 'yes' ? 0.0 : 15.0;
    }

    /**
     * Employment type & tenure sub-score (0–10 pts).
     *
     *  full_time     + ≥ 2 yrs  →  0 pts
     *  full_time     + < 2 yrs  →  3 pts
     *  part_time                →  5 pts
     *  self_employed            →  5 pts
     *  retired                  →  5 pts
     *  unemployed               → 10 pts
     */
    private function employmentRisk(string $type, float $years): float
    {
        if ($type === 'unemployed') return 10.0;

        $base = match ($type) {
            'full_time'     => 0.0,
            'part_time'     => 5.0,
            'self_employed' => 5.0,
            'retired'       => 5.0,
            default         => 5.0,
        };

        // Short tenure penalty for full-time employees
        if ($type === 'full_time' && $years < 2) {
            $base += 3.0;
        }

        return $base;
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Step 3 – Risk Level
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Classify the numeric risk score into a named tier.
     *
     *   0–35  → low
     *  36–65  → medium
     *  66–100 → high
     */
    private function classifyRiskLevel(float $score): string
    {
        if ($score <= 35) return 'low';
        if ($score <= 65) return 'medium';
        return 'high';
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Step 4 – Decision
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Apply business rules to produce a final lending decision.
     * Rules are evaluated in priority order (first match wins).
     */
    private function makeDecision(
        float  $riskScore,
        string $riskLevel,
        int    $creditScore,
        float  $dtiRatio
    ): string {
        // Hard rejects (order matters)
        if ($creditScore < 580)  return 'rejected';  // Poor credit → always reject
        if ($dtiRatio   > 50)    return 'rejected';  // Unaffordable debt load

        // Risk-level-based decision
        if ($riskLevel === 'high')   return 'rejected';
        if ($riskLevel === 'medium') return 'needs_review';

        return 'approved';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * LoanApplication Model
 *
 * Represents a single loan eligibility & credit risk assessment submission.
 * All monetary values are stored in the same currency unit as input.
 *
 * @property int    $id
 * @property string $name
 * @property int    $age
 * @property string $job_title
 * @property string $employment_type
 * @property float  $years_in_job
 * @property string $income_stability
 * @property float  $monthly_income
 * @property float  $monthly_debt
 * @property int    $credit_score
 * @property string $collateral
 * @property float  $loan_amount
 * @property int    $loan_duration
 * @property float  $dti_ratio
 * @property float  $risk_score
 * @property string $risk_level
 * @property string $decision
 */
class LoanApplication extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'loan_applications';

    /**
     * Mass-assignable attributes.
     * All form inputs + computed risk fields are listed here.
     */
    protected $fillable = [
        // Applicant personal info
        'name',
        'age',
        'job_title',

        // Employment
        'employment_type',
        'years_in_job',
        'income_stability',

        // Financial
        'monthly_income',
        'monthly_debt',
        'credit_score',
        'collateral',

        // Loan details
        'loan_amount',
        'loan_duration',

        // Computed risk fields (set by RiskEngine, not user)
        'dti_ratio',
        'risk_score',
        'risk_level',
        'decision',
    ];

    /**
     * Attribute casting for correct PHP types.
     */
    protected $casts = [
        'age'            => 'integer',
        'years_in_job'   => 'float',
        'monthly_income' => 'float',
        'monthly_debt'   => 'float',
        'credit_score'   => 'integer',
        'loan_amount'    => 'float',
        'loan_duration'  => 'integer',
        'dti_ratio'      => 'float',
        'risk_score'     => 'float',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // ──────────────────────────────────────────────────────────────────────────
    // Accessors / Helpers
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Return a human-readable label for the employment type.
     */
    public function getEmploymentTypeLabelAttribute(): string
    {
        return match ($this->employment_type) {
            'full_time'     => 'Full-Time',
            'part_time'     => 'Part-Time',
            'self_employed' => 'Self-Employed',
            'unemployed'    => 'Unemployed',
            'retired'       => 'Retired',
            default         => ucfirst($this->employment_type),
        };
    }

    /**
     * Return a human-readable label for the decision.
     */
    public function getDecisionLabelAttribute(): string
    {
        return match ($this->decision) {
            'approved'     => 'Approved',
            'needs_review' => 'Needs Review',
            'rejected'     => 'Rejected',
            default        => ucfirst($this->decision),
        };
    }

    /**
     * Return a Bootstrap/Tailwind color class for the decision badge.
     */
    public function getDecisionColorAttribute(): string
    {
        return match ($this->decision) {
            'approved'     => 'success',
            'needs_review' => 'warning',
            'rejected'     => 'danger',
            default        => 'secondary',
        };
    }

    /**
     * Return a Bootstrap/Tailwind color class for the risk level badge.
     */
    public function getRiskLevelColorAttribute(): string
    {
        return match ($this->risk_level) {
            'low'    => 'success',
            'medium' => 'warning',
            'high'   => 'danger',
            default  => 'secondary',
        };
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Query Scopes (used in Dashboard)
    // ──────────────────────────────────────────────────────────────────────────

    /** Scope: filter by decision */
    public function scopeByDecision($query, string $decision)
    {
        return $query->where('decision', $decision);
    }

    /** Scope: filter by risk level */
    public function scopeByRiskLevel($query, string $level)
    {
        return $query->where('risk_level', $level);
    }
}

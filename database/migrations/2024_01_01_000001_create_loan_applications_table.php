<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create loan_applications table
 * Stores all loan application data, risk scores, and decisions.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            // Primary key
            $table->id();

            // ── Applicant Personal Info ──────────────────────────────────────
            $table->string('name');                          // Full name
            $table->unsignedTinyInteger('age');              // Age in years
            $table->string('job_title');                     // Current job title

            // ── Employment Info ──────────────────────────────────────────────
            $table->enum('employment_type', [
                'full_time', 'part_time', 'self_employed', 'unemployed', 'retired'
            ]);
            $table->decimal('years_in_job', 5, 2);          // Years at current job
            $table->enum('income_stability', [
                'stable', 'moderate', 'unstable'
            ]);

            // ── Financial Info ───────────────────────────────────────────────
            $table->decimal('monthly_income', 12, 2);       // Monthly gross income
            $table->decimal('monthly_debt', 12, 2);         // Existing monthly debt payments
            $table->unsignedSmallInteger('credit_score');   // Credit score 300–850
            $table->enum('collateral', ['yes', 'no']);      // Has collateral?

            // ── Loan Details ─────────────────────────────────────────────────
            $table->decimal('loan_amount', 15, 2);          // Requested loan amount
            $table->unsignedTinyInteger('loan_duration');   // Duration in months

            // ── Computed Risk Fields ─────────────────────────────────────────
            $table->decimal('dti_ratio', 5, 2);             // Debt-to-Income ratio (%)
            $table->decimal('risk_score', 5, 2);            // Risk score 0–100
            $table->enum('risk_level', ['low', 'medium', 'high']);
            $table->enum('decision', ['approved', 'needs_review', 'rejected']);

            // ── Timestamps ───────────────────────────────────────────────────
            $table->timestamps();                            // created_at & updated_at

            // ── Indexes for dashboard filtering ─────────────────────────────
            $table->index('decision');
            $table->index('risk_level');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};

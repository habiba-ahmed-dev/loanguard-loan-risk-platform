<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Loan Eligibility & Credit Risk Assessment Application
|
| Public Routes:
|   GET  /           → Show loan application form
|   POST /evaluate   → Process risk assessment & save to DB
|
| Admin Routes:
|   GET  /dashboard  → Analytics dashboard with charts and filters
|
*/

// ── Public: Loan Application ──────────────────────────────────────────────────

Route::get('/', [LoanController::class, 'showForm'])->name('loan.form');

Route::post('/evaluate', [LoanController::class, 'evaluate'])->name('loan.evaluate');

// ── Admin: Analytics Dashboard ────────────────────────────────────────────────

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

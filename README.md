# LoanGuard - Loan Eligibility and Credit Risk Assessment

A Laravel web application that scores a loan application and returns an eligibility decision: a public application form, a rule-based risk engine, and an admin dashboard with charts and filters.

Built as a graduation project. The Python scoring service that goes with it is published separately as [LoanGuard Risk Assessment API](https://github.com/habiba-ahmed-dev/loanguard-risk-api).

## What it does

- Public application form collecting personal, employment and financial details, validated server side before anything is scored
- Risk engine service that computes the debt-to-income ratio, a 0 to 100 risk score from five weighted factors, a risk level and a decision
- Decision rules: a credit score below 580 or a DTI above 50 percent rejects outright, high risk rejects, medium risk goes to review, everything else is approved
- Result page showing the computed metrics next to the outcome
- Admin dashboard showing totals, approval counts, average risk score, a doughnut chart and a bar chart, plus a filterable and paginated table of applications
- Each application is saved through a migration backed `loan_applications` table

## How the score is built

Five weighted factors, 100 points in total:

| Factor | Weight |
| --- | --- |
| Credit score | 35 |
| Debt-to-income ratio | 25 |
| Income stability | 15 |
| Collateral | 15 |
| Employment type and tenure | 10 |

Risk levels: 0 to 35 low, 36 to 65 medium, 66 to 100 high. The thresholds and tiers are documented in `app/Services/RiskEngine.php`.

## Stack

PHP 8.2, Laravel 11, MySQL, Blade templates, Chart.js for the dashboard charts.

## Database

One table, `loan_applications`, created by `database/migrations/2024_01_01_000001_create_loan_applications_table.php`. It holds the applicant's name, age, job title, employment type, years in the job, income stability, monthly income and debt, credit score, collateral flag, requested amount and duration, plus the computed risk fields.

## Running it

1. `composer install`
2. Copy `.env.example` to `.env` and set the MySQL database name, user and password
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan serve`, then open `http://localhost:8000`

## Limitations

This was a graduation project, so it is built to show the full flow rather than to lend money. The scoring weights and thresholds are fixed in code and were not calibrated against real loan performance data, and the dashboard at `/dashboard` has no authentication in front of it, so anyone with the URL can see every stored applicant. Before any real use it would need access control, encryption of personal data, and thresholds set from actual historical data.

## Licence

`composer.json` declares MIT.

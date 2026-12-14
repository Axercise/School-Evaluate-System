# School Evaluate System

A secure, modern school teacher evaluation system built with **Laravel 13**, **Blade**, **Tailwind CSS v4**, and **MySQL**.

## Features

- **Three Role Portals (RBAC)**:
  - **Student**: View class subjects for the active term, track remaining evaluations, and submit anonymous 1–5 Likert ratings plus qualitative feedback.
  - **Teacher**: Filter evaluation summaries by academic term, inspect per-question score distributions and averages, read anonymous student feedback, and export UTF-8 CSV reports for Excel.
  - **Admin**: View school-wide completion KPIs, manage academic terms (open/close evaluation windows), CRUD subjects, questions, class schedules, and users, inspect evaluations, and bulk-import users via CSV.
- **Security Built In**:
  - Role-based route middleware (`EnsureUserHasRole`) across all endpoints.
  - Bcrypt password hashing (`Hash`) and masked National IDs (`citizen_id_masked`) for privacy/PDPA protection.
  - Login rate limiting, session regeneration, CSRF protection on all mutating actions, and Blade auto-escaping against XSS.
  - Atomic database transactions and strict `ONLY_FULL_GROUP_BY` SQL queries.

## Quick Setup (Laragon / Local PHP 8.3+)

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Then open `http://127.0.0.1:8000`.

## Running Tests

```bash
php artisan test
```

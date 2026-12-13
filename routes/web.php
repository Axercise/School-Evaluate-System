<?php

use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\StudentEvaluationController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

// Public / Guest Authentication
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:15,1')
        ->name('login.submit');
});

// Authenticated Common Account Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account/password', [AuthController::class, 'showPasswordForm'])->name('account.password.edit');
    Route::put('/account/password', [AuthController::class, 'updatePassword'])->name('account.password.update');
});

// Student Zone (strictly role:student)
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/', [StudentEvaluationController::class, 'index'])->name('dashboard');
        Route::get('/evaluate/{assignment}', [StudentEvaluationController::class, 'create'])->name('evaluate.create');
        Route::post('/evaluate/{assignment}', [StudentEvaluationController::class, 'store'])->name('evaluate.store');
    });

// Teacher Zone (strictly role:teacher, always scoped to Auth::id())
Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/subjects/{subject}', [TeacherDashboardController::class, 'show'])->name('subjects.show');
        Route::get('/subjects/{subject}/export', [TeacherDashboardController::class, 'exportCsv'])->name('subjects.export');
    });

// Admin Zone (strictly role:admin — every GET and mutating action protected)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Academic Terms
        Route::get('/terms', [TermController::class, 'index'])->name('terms.index');
        Route::post('/terms', [TermController::class, 'store'])->name('terms.store');
        Route::patch('/terms/{term}/activate', [TermController::class, 'activate'])->name('terms.activate');
        Route::patch('/terms/{term}/toggle-open', [TermController::class, 'toggleOpen'])->name('terms.toggle-open');
        Route::delete('/terms/{term}', [TermController::class, 'destroy'])->name('terms.destroy');

        // Subjects
        Route::delete('/subjects/bulk', [SubjectController::class, 'bulkDestroy'])->name('subjects.bulk-destroy');
        Route::resource('subjects', SubjectController::class)->except(['show']);

        // Evaluation Questions
        Route::delete('/questions/bulk', [QuestionController::class, 'bulkDestroy'])->name('questions.bulk-destroy');
        Route::patch('/questions/{question}/toggle', [QuestionController::class, 'toggleActive'])->name('questions.toggle');
        Route::resource('questions', QuestionController::class)->except(['show']);

        // Class-to-Subject-and-Teacher Assignments (Studied)
        Route::resource('assignments', AssignmentController::class)->except(['show']);

        // Users + Bulk CSV Import + Evaluation Inspection
        Route::get('/users/import', [UserController::class, 'showImport'])->name('users.import');
        Route::post('/users/import', [UserController::class, 'importCsv'])->name('users.import.store');
        Route::get('/users/import/template', [UserController::class, 'downloadImportTemplate'])->name('users.import.template');
        Route::get('/users/{user}/student-evaluations', [UserController::class, 'studentEvaluations'])->name('users.student-evaluations');
        Route::get('/users/{user}/student-evaluations/{evaluation}', [UserController::class, 'studentEvaluationDetail'])->name('users.student-evaluation-detail');
        Route::get('/users/{user}/teacher-evaluations', [UserController::class, 'teacherEvaluations'])->name('users.teacher-evaluations');
        Route::get('/users/{user}/teacher-evaluations/{subject}', [UserController::class, 'teacherEvaluationSummary'])->name('users.teacher-evaluation-summary');
        Route::get('/users/{user}/teacher-evaluations/{subject}/export', [UserController::class, 'exportTeacherSummaryCsv'])->name('users.teacher-evaluation-export');
        Route::resource('users', UserController::class)->except(['show']);
    });

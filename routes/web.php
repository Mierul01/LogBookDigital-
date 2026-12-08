<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Models\Semester;
use Illuminate\Support\Facades\Route;

// Landing page for visitors; signed-in users go straight to their dashboard.
Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome', ['semester' => Semester::current()]))->name('home');

// Live demo only: open a sample account with one click.
Route::post('demo/{role}', [DemoController::class, 'enter'])->middleware('throttle:30,1')->name('demo.enter');


Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    Route::get('forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:6,1')->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('logbooks/report', [LogbookController::class, 'report'])->name('logbooks.report');
    Route::resource('logbooks', LogbookController::class)->middleware('demo:files');
    Route::get('logbooks/{logbook}/attachments/{attachment}', [LogbookController::class, 'attachment'])->name('logbooks.attachment');
    Route::put('logbooks/{logbook}/review', [LogbookController::class, 'review'])->name('logbooks.review');

    Route::get('notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('profile', [ProfileController::class, 'update'])->middleware('demo')->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'password'])->middleware('demo')->name('profile.password');
    Route::put('profile/project', [ProfileController::class, 'project'])->middleware('role:student')->name('profile.project');

    Route::middleware('role:supervisor')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/students.csv', [ReportController::class, 'exportStudents'])->name('reports.students.export');
    });

    // Supervisors: their students, and the semester set-up.
    Route::middleware(['role:supervisor', 'demo'])->group(function () {
        Route::get('students/import', [StudentImportController::class, 'create'])->name('students.import.create');
        Route::post('students/import', [StudentImportController::class, 'store'])->name('students.import.store');
        Route::get('students/import/template.csv', [StudentImportController::class, 'template'])->name('students.import.template');
        Route::resource('students', StudentController::class)->except('show');
        Route::resource('semesters', SemesterController::class)->except('show');
        Route::post('semesters/{semester}/current', [SemesterController::class, 'makeCurrent'])->name('semesters.current');
    });
});

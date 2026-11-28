<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DatabaseController;
use App\Http\Controllers\Admin\FieldOptionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MentalHealthResourceController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Public appointment request form (students, teachers/professors, parents)
Route::get('/appointments/request', [AppointmentController::class, 'create'])->name('appointments.request');
Route::post('/appointments/request', [AppointmentController::class, 'store'])->middleware('throttle:5,1')->name('appointments.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('students/{student}/pdf', [StudentController::class, 'pdf'])->name('students.pdf');
    Route::resource('students', StudentController::class);
    Route::resource('referrals', ReferralController::class)->except(['show', 'destroy']);
    Route::resource('resources', MentalHealthResourceController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('events', [CalendarEventController::class, 'index'])->name('events.index');
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');

    Route::middleware('role:admin')->group(function () {
        Route::resource('events', CalendarEventController::class)->only(['create', 'store', 'destroy']);

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::patch('users/{user}/password', [UserController::class, 'resetPassword'])->name('users.password');

            Route::get('options', [FieldOptionController::class, 'index'])->name('options.index');
            Route::post('options', [FieldOptionController::class, 'store'])->name('options.store');
            Route::delete('options/{option}', [FieldOptionController::class, 'destroy'])->name('options.destroy');

            Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
            Route::get('database', [DatabaseController::class, 'index'])->name('database.index');
            Route::get('database/{table}/export', [DatabaseController::class, 'export'])->name('database.export');
        });
    });
});

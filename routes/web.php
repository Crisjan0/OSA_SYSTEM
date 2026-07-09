<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OffenseMatrixController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SanctionMonitoringController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ViolationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::post('students/import', [StudentController::class, 'importStore'])->name('students.import.store');
    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::get('students/template', [StudentController::class, 'template'])->name('students.template');

    Route::resource('students', StudentController::class);
    Route::get('students/{student}/violations', [StudentController::class, 'violations'])->name('students.violations');

    Route::resource('violations', ViolationRecordController::class);
    Route::get('reports/monthly', [DashboardController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('reports/student/{student}', [DashboardController::class, 'studentReport'])->name('reports.student');

    Route::resource('offense-matrices', OffenseMatrixController::class);
    Route::resource('sanction-monitorings', SanctionMonitoringController::class)->only(['index']);
    Route::post('sanction-monitorings/{sanctionMonitoring}/complete', [SanctionMonitoringController::class, 'complete'])->name('sanction-monitorings.complete');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'index'])->name('users');
        Route::post('/users/{user}/approve', [AdminController::class, 'approve'])->name('users.approve');
        Route::patch('/users/{user}/reject', [AdminController::class, 'reject'])->name('users.reject');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

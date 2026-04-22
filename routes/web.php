<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// ── Root redirect ──────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('admin.login'));

// ── Auth (guest only) ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminController::class, 'login_index'])->name('admin.login');
    Route::post('/admin/login', [AdminController::class, 'login_post'])->name('admin.login.post');
});

Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// ── Protected admin routes ─────────────────────────────────────────────────
Route::middleware('admin.auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard_index'])->name('admin.dashboard');

    // Departments
    Route::get('/departments', [AdminController::class, 'department_index'])->name('admin.departments');
    Route::post('/departments', [AdminController::class, 'department_store'])->name('admin.departments.store');
    Route::get('/departments/template', [AdminController::class, 'department_template'])->name('admin.departments.template');
    Route::post('/departments/import', [AdminController::class, 'department_import'])->name('admin.departments.import');
    Route::put('/departments/{id}', [AdminController::class, 'department_update'])->name('admin.departments.update');
    Route::delete('/departments/{id}', [AdminController::class, 'department_destroy'])->name('admin.departments.destroy');

    // Designations
    Route::get('/designations', [AdminController::class, 'designation_index'])->name('admin.designations');
    Route::post('/designations', [AdminController::class, 'designation_store'])->name('admin.designations.store');
    Route::get('/designations/template', [AdminController::class, 'designation_template'])->name('admin.designations.template');
    Route::post('/designations/import', [AdminController::class, 'designation_import'])->name('admin.designations.import');
    Route::put('/designations/{id}', [AdminController::class, 'designation_update'])->name('admin.designations.update');
    Route::delete('/designations/{id}', [AdminController::class, 'designation_destroy'])->name('admin.designations.destroy');

    // Employees
    Route::get('/employees', [AdminController::class, 'employee_index'])->name('admin.employees');
    Route::post('/employees', [AdminController::class, 'employee_store'])->name('admin.employees.store');
    Route::get('/employees/next-code', [AdminController::class, 'employee_next_code'])->name('admin.employees.nextCode');
    Route::get('/employees/template', [AdminController::class, 'employee_template'])->name('admin.employees.template');
    Route::post('/employees/import', [AdminController::class, 'employee_import'])->name('admin.employees.import');
    Route::post('/employees/{id}/update', [AdminController::class, 'employee_update'])->name('admin.employees.update');
    Route::put('/employees/{id}', [AdminController::class, 'employee_update']);
    Route::delete('/employees/{id}', [AdminController::class, 'employee_destroy'])->name('admin.employees.destroy');
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CpanelMigrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing Website & Demo Product
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/zorvi-x1', [LandingController::class, 'zorviDemo'])->name('zorvi.demo');
Route::post('/contact', [LandingController::class, 'submitInquiry'])->name('contact.submit');

// cPanel Migration Runner
Route::get('/cpanel/migrations', [CpanelMigrationController::class, 'index'])->name('cpanel.migrations');
Route::post('/cpanel/migrations', [CpanelMigrationController::class, 'run'])->name('cpanel.migrations.run');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Quality Management Dashboard
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/projects', [DashboardController::class, 'projects'])->name('projects');
    Route::post('/projects', [DashboardController::class, 'storeProject'])->name('projects.store');

    Route::get('/inspections', [DashboardController::class, 'inspections'])->name('inspections');
    Route::post('/inspections', [DashboardController::class, 'storeInspection'])->name('inspections.store');
    Route::patch('/inspections/{record}', [DashboardController::class, 'updateInspectionOutcome'])->name('inspections.update');

    Route::get('/evidence', [DashboardController::class, 'evidence'])->name('evidence');
    Route::post('/evidence', [DashboardController::class, 'storeEvidence'])->name('evidence.store');

    Route::get('/defects', [DashboardController::class, 'defects'])->name('defects');
    Route::post('/defects', [DashboardController::class, 'storeDefect'])->name('defects.store');
    Route::patch('/defects/{defect}', [DashboardController::class, 'reviewDefect'])->name('defects.update');

    Route::get('/corrective-actions', [DashboardController::class, 'correctiveActions'])->name('capas');
    Route::post('/corrective-actions', [DashboardController::class, 'storeCorrectiveAction'])->name('capas.store');
    Route::patch('/corrective-actions/{action}', [DashboardController::class, 'updateCorrectiveAction'])->name('capas.update');

    Route::get('/audit-logs', [DashboardController::class, 'auditLogs'])->name('audit');
    Route::get('/reports/export', [DashboardController::class, 'exportReport'])->name('export');
});

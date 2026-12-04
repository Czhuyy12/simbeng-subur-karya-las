<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RabCategoryController;
use App\Http\Controllers\RabItemController;
use App\Http\Controllers\ScheduleItemController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
    // Hak akses khusus Admin
    Route::middleware('role:admin')->group(function () {

        Route::resource('projects', ProjectController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('rab-categories', RabCategoryController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('rab-items', RabItemController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('schedule-items', ScheduleItemController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('users', UserController::class);
    });

    // Proyek: Admin dan Operator dapat melihat
    Route::resource('projects', ProjectController::class)
        ->only(['index', 'show']);

    // Kategori RAB: Admin dan Operator dapat melihat
    Route::resource('rab-categories', RabCategoryController::class)
        ->only(['index', 'show']);

    // Rincian RAB: Admin dan Operator dapat melihat
    Route::resource('rab-items', RabItemController::class)
        ->only(['index', 'show']);

    // Jadwal: Admin dan Operator dapat melihat
    Route::resource('schedule-items', ScheduleItemController::class)
        ->only(['index', 'show']);

    // Hak akses khusus Operator Bengkel
    Route::middleware('role:operator')->group(function () {
    Route::get('/schedule-items/{scheduleItem}/progress/edit', [ScheduleItemController::class, 'editProgress'])
        ->name('schedule-items.edit-progress');

    Route::patch('/schedule-items/{scheduleItem}/progress', [ScheduleItemController::class, 'updateProgress'])
        ->name('schedule-items.update-progress');
    });
});
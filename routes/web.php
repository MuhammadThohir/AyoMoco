<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanReturnController;
use App\Http\Controllers\ReportController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Route pengguna yang sudah login
Route::middleware(['auth'])->group(function () {

    // =========================
    // PROFILE
    // =========================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // =========================
    // JOBS
    // =========================
    Route::resource('jobs', JobController::class);
});

// =========================
// ADMIN
// =========================
Route::middleware(['auth', 'admin'])->group(function () {

    // Buku
    Route::resource('books', BookController::class);

    // Kategori
    Route::resource('categories', CategoryController::class);

    // Anggota
    Route::resource('members', MemberController::class);

    // Pengguna
    Route::resource('users', UserController::class);

    // Peminjaman
    Route::resource('loans', LoanController::class)
        ->except(['show']);

    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])
        ->name('loans.approve');

    Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])
        ->name('loans.reject');

    // Pengembalian
    Route::get('/returns', [LoanReturnController::class, 'index'])
        ->name('returns.index');

    Route::get('/returns/create', [LoanReturnController::class, 'create'])
        ->name('returns.create');

    Route::post('/returns', [LoanReturnController::class, 'store'])
        ->name('returns.store');

    Route::post('/returns/{id}/approve', [LoanReturnController::class, 'approve'])
        ->name('returns.approve');

    Route::post('/returns/{id}/reject', [LoanReturnController::class, 'reject'])
        ->name('returns.reject');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Pengelolaan pekerjaan
    Route::post('/jobs/{job}/activate', [JobController::class, 'activate'])
        ->name('jobs.activate');

    Route::post('/jobs/{job}/deactivate', [JobController::class, 'deactivate'])
        ->name('jobs.deactivate');

    Route::post('/jobs/{job}/premium', [JobController::class, 'premium'])
        ->name('jobs.premium');

    Route::post('/jobs/{job}/unpremium', [JobController::class, 'unpremium'])
        ->name('jobs.unpremium');

    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings', [SettingController::class, 'update'])
        ->name('settings.update');
});

// Authentication Laravel Breeze
require __DIR__.'/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;

// Halaman Depan diarahkan ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login-post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout-web');

// Admin Routes (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD User Lengkap (Otomatis generate 7 route: index, create, store, show, edit, update, destroy)
    Route::resource('users', App\Http\Controllers\Web\UserController::class);

    // HALAQOH ROUTES
    Route::resource('halaqohs', App\Http\Controllers\Web\HalaqohController::class);

    // Route khusus tambah/hapus member
    Route::post('/halaqohs/{id}/add-member', [App\Http\Controllers\Web\HalaqohController::class, 'addMember'])->name('halaqohs.addMember');
    Route::post('/members/{id}/remove', [App\Http\Controllers\Web\HalaqohController::class, 'removeMember'])->name('halaqohs.removeMember');

    Route::get('/reports', [App\Http\Controllers\Web\ReportController::class, 'index'])->name('reports.index');
Route::post('/reports/print', [App\Http\Controllers\Web\ReportController::class, 'printPdf'])->name('reports.print');

Route::get('/settings', [App\Http\Controllers\Web\SettingController::class, 'index'])->name('settings.index');
Route::put('/settings', [App\Http\Controllers\Web\SettingController::class, 'update'])->name('settings.update');
});

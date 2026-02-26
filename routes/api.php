<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// URL PUBLIK (Bisa diakses tanpa login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/forgot-password', [App\Http\Controllers\Api\ResetPasswordController::class, 'requestOtp']);
Route::post('/reset-password', [App\Http\Controllers\Api\ResetPasswordController::class, 'resetPassword']);

// URL PRIVATE (Harus login & punya Token)
// Middleware 'auth:sanctum' bertugas mengecek token valid atau tidak
Route::middleware('auth:sanctum')->group(function () {

    // Test untuk melihat data diri sendiri
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route Setoran
    Route::post('/setoran', [App\Http\Controllers\Api\SetoranController::class, 'store']); // Mengajukan
    Route::get('/setoran', [App\Http\Controllers\Api\SetoranController::class, 'index']); // Melihat Riwayat

    // Route untuk Ustadz menilai (Perhatikan ada {id} karena kita harus tahu setoran mana yg dinilai)
    Route::put('/setoran/{id}', [App\Http\Controllers\Api\SetoranController::class, 'update']);

    // ... route setoran yang sebelumnya sudah ada

    // Route Manajemen Halaqoh (Admin Only)
    Route::apiResource('halaqoh', App\Http\Controllers\Api\HalaqohController::class);

    // Route khusus untuk memasukkan santri
    Route::post('/halaqoh/add-santri', [App\Http\Controllers\Api\HalaqohController::class, 'addSantri']);

    Route::get('/surahs', [App\Http\Controllers\Api\SurahController::class, 'index']);

    Route::get('/setoran/pending', [App\Http\Controllers\Api\SetoranController::class, 'indexPending']);

    // Fitur Profil
    Route::get('/profile', [App\Http\Controllers\Api\ProfileController::class, 'show']);
    Route::post('/profile', [App\Http\Controllers\Api\ProfileController::class, 'update']);

    Route::get('/audio/{path}', function ($path) {
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Content-Type' => 'audio/mp4',
            'Accept-Ranges' => 'bytes',
        ]);
    })->where('path', '.*');

    Route::get('/ustadz/students', [App\Http\Controllers\Api\HalaqohController::class, 'myStudents']);

    Route::get('/dashboard/santri-stats', [App\Http\Controllers\Api\DashboardController::class, 'santriStats']);

    Route::get('/targets', [App\Http\Controllers\Api\TargetController::class, 'index']);
    Route::post('/targets', [App\Http\Controllers\Api\TargetController::class, 'store']);
    Route::put('/targets/{id}', [App\Http\Controllers\Api\TargetController::class, 'update']);
    Route::delete('/targets/{id}', [App\Http\Controllers\Api\TargetController::class, 'destroy']);

    Route::post('/attendance', [App\Http\Controllers\Api\AttendanceController::class, 'store']);

    // {id} di sini adalah ID santri yang mau dilihat
    Route::get('/ustadz/santri-history/{id}', [App\Http\Controllers\Api\SetoranController::class, 'historyBySantri']);

    Route::get('/notifications', [App\Http\Controllers\Api\NotificationController::class, 'index']);


    // ROUTE AL-QURAN LOKAL
    Route::get('/surahs', [App\Http\Controllers\Api\QuranController::class, 'index']);
    Route::get('/surahs/{id}', [App\Http\Controllers\Api\QuranController::class, 'show']);

});

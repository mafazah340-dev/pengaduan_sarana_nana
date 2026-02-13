<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InputAspirasiController;
use App\Http\Controllers\Admin\DataPenggunaController;
use App\Http\Controllers\Admin\DataUserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AspirasiController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Kepsek\LaporanKepsekController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Kepsek\DashboardKepsekController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\AspirasiSiswaController;
use App\Imports\SiswaImport;

// =======================
// HALAMAN DEPAN
// =======================
Route::get('/', [IndexController::class, 'index'])->name('home');

// =======================
// LOGIN & LOGOUT
// =======================

// Halaman login
Route::get('/login', function () {
    return redirect('/'); // redirect ke landing page di mana login form ada
})->name('login');

// Submit login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =======================
// INPUT ASPIRASI (SISWA)
// =======================
Route::middleware(['auth', RoleMiddleware::class])->group(function () {
    Route::get('/InputAspirasi', [InputAspirasiController::class, 'index'])->name('InputAspirasi');
    Route::post('/InputAspirasi', [InputAspirasiController::class, 'store'])->name('InputAspirasi.store');
    Route::post('/aspirasi/store', [InputAspirasiController::class, 'store'])->name('aspirasi.store');
});

// =======================
// KEPALA SEKOLAH (KEPSEK)
// =======================
Route::prefix('kepsek')->name('kepsek.')->middleware(['auth', RoleMiddleware::class])->group(function () {
    Route::get('/dashboard', [DashboardKepsekController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanKepsekController::class, 'index'])->name('laporan');
    Route::get('/laporan/pdf', [LaporanKepsekController::class, 'exportPdf'])->name('laporan.pdf');
});

// =======================
// ADMIN ROUTES
// =======================
Route::prefix('admin')->name('admin.')->middleware(['auth', RoleMiddleware::class])->group(function () {

    // Dashboard
    Route::get('/index', [DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  
    Route::prefix('datapengguna')->name('datapengguna.')->group(function () {
        Route::get('/', [DataPenggunaController::class, 'index'])->name('index');
        Route::post('/', [DataPenggunaController::class, 'store'])->name('store');
        Route::put('/{nisn}', [DataPenggunaController::class, 'update'])->name('update');
        Route::delete('/{nisn}', [DataPenggunaController::class, 'destroy'])->name('destroy');

        // 🔥 PENTING: route import harus di sini
        Route::post('/import', [DataPenggunaController::class, 'import'])->name('import');
   

});

  

    // Data User
    Route::prefix('datauser')->name('datauser.')->group(function () {
        Route::get('/', [DataUserController::class, 'index'])->name('index');
        Route::post('/', [DataUserController::class, 'store'])->name('store');
        Route::put('/{id_user}', [DataUserController::class, 'update'])->name('update');
        Route::delete('/{id_user}', [DataUserController::class, 'destroy'])->name('destroy');
    });

    // Kategori
    Route::prefix('kategori')->name('kategori.')->group(function () {
        Route::get('/', [KategoriController::class, 'index'])->name('index');
        Route::post('/', [KategoriController::class, 'store'])->name('store');
        Route::put('/{id_kategori}', [KategoriController::class, 'update'])->name('update');
        Route::delete('/{id_kategori}', [KategoriController::class, 'destroy'])->name('destroy');
    });

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
  
    // Aspirasi
    Route::prefix('aspirasi')->name('aspirasi.')->group(function () {
    Route::get('daftar', [AspirasiController::class, 'daftar'])->name('daftar');
   Route::post('/{id}/setuju', [AspirasiController::class, 'setuju'])->name('admin.aspirasi.setuju');
    Route::post('reject/{id}', [AspirasiController::class, 'reject'])->name('reject');
    Route::post('feedback/{id}', [AspirasiController::class, 'storeFeedback'])->name('feedback.store');
        Route::get('/riwayat', [AspirasiController::class, 'riwayat'])->name('riwayat');

        // Feedback
        Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
        Route::post('/{id}/feedback', [AspirasiController::class, 'storeFeedback'])->name('feedback.store');
        Route::post('/feedback/{id}/balas', [FeedbackController::class, 'balas'])->name('feedback.balas');
        Route::put('/feedback/{id}/update', [FeedbackController::class, 'update'])->name('feedback.update');
    });
});

// =======================
// PROFILE UPDATE
// =======================
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// =======================
// DASHBOARD REDIRECT BERDASARKAN ROLE
// =======================
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.index');
    }

    if ($role === 'kepsek') {
        return redirect()->route('kepsek.dashboard');
    }

    return redirect()->route('home');
})->middleware('auth')->name('dashboard.redirect');

Route::post('/admin/aspirasi/{id}/setuju', [AspirasiController::class, 'setuju'])
    ->name('admin.aspirasi.setuju');
 Route::post('/admin/aspirasi/{id}/tolak', [AspirasiController::class, 'tolak'])
    ->name('admin.aspirasi.tolak');
    Route::middleware(['auth'])->group(function () {

    Route::get('/aspirasi-saya', [AspirasiSiswaController::class, 'index'])
        ->name('aspirasi.saya');

});


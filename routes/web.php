<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeamananController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Login (throttle: maksimal 5 percobaan per menit, mencegah brute force)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua halaman di bawah ini wajib login
Route::middleware('auth')->group(function () {

    // Admin dan user biasa boleh melihat data
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/mahasiswa/data', [MahasiswaController::class, 'data'])->name('mahasiswa.data');

    Route::get('/keamanan-demo', [KeamananController::class, 'index'])->name('keamanan.demo');
    Route::post('/keamanan-demo', [KeamananController::class, 'kirimKomentar'])->name('keamanan.komentar');

    // Hanya admin yang boleh tambah, ubah, hapus
    Route::middleware('role:admin')->group(function () {
        Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
    });
});

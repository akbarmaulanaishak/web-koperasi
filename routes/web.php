<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route Tutup Notifikasi Anggota
    Route::post('/notifikasi/baca', [DashboardController::class, 'bacaNotifikasi'])->name('notifikasi.baca');

    // Route Manajemen Anggota
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

    // Route Pinjaman & Angsuran
    Route::get('/pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');
    Route::post('/pinjaman', [PinjamanController::class, 'store'])->name('pinjaman.store');
    Route::patch('/pinjaman/{id}/approve', [PinjamanController::class, 'approve'])->name('pinjaman.approve');
    Route::patch('/pinjaman/{id}/reject', [PinjamanController::class, 'reject'])->name('pinjaman.reject');
    Route::post('/pinjaman/{pinjamanId}/bayar-angsuran', [PinjamanController::class, 'bayarAngsuran'])->name('angsuran.bayar');
    Route::patch('/angsuran/{id}/lunasi', [PinjamanController::class, 'lunasiSatuan'])->name('angsuran.lunasi');
    Route::delete('/pinjaman/{id}', [PinjamanController::class, 'destroy'])->name('pinjaman.destroy');

    // Route Simpanan
    Route::get('/simpanan', [SimpananController::class, 'index'])->name('simpanan.index');
    Route::post('/simpanan', [SimpananController::class, 'store'])->name('simpanan.store');
    Route::patch('/simpanan/{id}/approve', [SimpananController::class, 'approve'])->name('simpanan.approve');
    Route::patch('/simpanan/{id}/reject', [SimpananController::class, 'reject'])->name('simpanan.reject');
    Route::delete('/simpanan/{id}', [SimpananController::class, 'destroy'])->name('simpanan.destroy');

    // Route Profile Bawaan
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
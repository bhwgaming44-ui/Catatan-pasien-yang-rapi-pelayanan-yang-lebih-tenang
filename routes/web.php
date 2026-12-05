<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienKunjunganController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [PasienKunjunganController::class, 'dashboard'])->name('dashboard');
    Route::get('/kunjungan', [PasienKunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('/kunjungan-ulang', [PasienKunjunganController::class, 'kunjunganUlang'])->name('kunjungan.ulang');
    Route::post('/kunjungan', [PasienKunjunganController::class, 'store'])->name('kunjungan.store');
    Route::put('/kunjungan/{kunjungan}', [PasienKunjunganController::class, 'update'])->name('kunjungan.update');
    Route::delete('/kunjungan/{kunjungan}', [PasienKunjunganController::class, 'destroy'])->name('kunjungan.destroy');
    Route::get('/kunjungan/export', [PasienKunjunganController::class, 'exportCsv'])->name('kunjungan.export');

    Route::get('/pasien/{pasien}', [PasienKunjunganController::class, 'showPasien'])->name('pasien.show');

    Route::get('/rekap-tahun', [PasienKunjunganController::class, 'rekapTahun'])->name('rekap.tahun');
    Route::get('/bandingkan-bulan', [PasienKunjunganController::class, 'bandingkan'])->name('rekap.bandingkan');

    Route::get('/profil', [AuthController::class, 'profil'])->name('profil.index');
    Route::post('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [AuthController::class, 'updatePassword'])->name('profil.password');
    Route::put('/profil/akun/{akun}', [AuthController::class, 'updateAsisten'])->name('profil.akun.update');
});

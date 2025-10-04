<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Middleware\CheckLogin;

Route::get('/', [AuthController::class,'showLogin'])->name('login');
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.post');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware([CheckLogin::class])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/dashboard/pegawai', [DashboardController::class, 'pegawai'])->name('dashboard.pegawai');

    // Resource CRUD Pegawai (admin only)
    Route::resource('pegawai', PegawaiController::class);

    // Pegawai routes
    Route::get('/profil', [PegawaiController::class, 'profil'])->name('pegawai.profil');
    Route::get('/absen', [PegawaiController::class, 'absen'])->name('pegawai.absen');
    Route::post('/absen-submit', [PegawaiController::class, 'absenSubmit'])->name('pegawai.absen.submit');

    // Absensi routes
    Route::post('/absen/hadir', [App\Http\Controllers\AbsensiController::class, 'absenHadir'])->name('absen.hadir');
    Route::get('/absen/tidak-hadir', [App\Http\Controllers\AbsensiController::class, 'formTidakHadir'])->name('absen.tidakHadir.form');
    Route::post('/absen/tidak-hadir', [App\Http\Controllers\AbsensiController::class, 'absenTidakHadir'])->name('absen.tidakHadir');
    Route::get('/absen/tidak-hadir/success', [App\Http\Controllers\AbsensiController::class, 'tidakHadirSuccess'])->name('absen.tidakHadir.success');

    // Admin routes
    Route::get('/admin/profil-pegawai', [PegawaiController::class, 'profilPegawai'])->name('admin.profilpegawai');
    Route::get('/admin/absen/tidak-hadir', [App\Http\Controllers\AbsensiController::class, 'listTidakHadir'])->name('admin.absen.tidakHadir');
    Route::patch('/admin/absen/konfirmasi/{id}', [App\Http\Controllers\AbsensiController::class, 'konfirmasiTidakHadir'])->name('absen.konfirmasi');
});





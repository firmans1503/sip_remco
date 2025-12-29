<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengawasController;
use App\Http\Controllers\HRDController;
use Illuminate\Support\Facades\Route;

/*
||--------------------------------------------------------------------------
|| Authentication Routes
||--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
||--------------------------------------------------------------------------
|| Pengawas Routes (Middleware Auth & Role)
||--------------------------------------------------------------------------
*/
Route::middleware(['auth.session', 'peran:pengawas'])->group(function() {

    // Dashboard Pengawas
    Route::get('/pengawas/dashboard', [PengawasController::class, 'dashboard'])->name('pengawas.dashboard');

    // Halaman Laporan
    Route::get('/pengawas/laporan', [PengawasController::class, 'laporan'])->name('pengawas.laporan');

    // Tambah Laporan
    Route::get('/pengawas/laporan/tambah', [PengawasController::class, 'tambahLaporan'])->name('pengawas.laporan.tambah');
    Route::post('/pengawas/laporan/store', [PengawasController::class, 'storeLaporan'])->name('pengawas.laporan.store');

    // Edit Laporan
    Route::get('/pengawas/laporan/edit/{id}', [PengawasController::class, 'editLaporan'])->name('pengawas.laporan.edit');
    Route::post('/pengawas/laporan/update/{id}', [PengawasController::class, 'updateLaporan'])->name('pengawas.laporan.update');

    // Hapus Laporan
    Route::get('/pengawas/laporan/hapus/{id}', [PengawasController::class, 'hapusLaporan'])->name('pengawas.laporan.hapus');

    // AJAX: Ambil NIP berdasarkan nama pegawai
    Route::get('/pengawas/get-nip/{nama_pegawai}', [PengawasController::class, 'getNip'])->name('pengawas.getNip');
});

/*
||--------------------------------------------------------------------------
|| HRD Routes (Middleware Auth & Role)
||--------------------------------------------------------------------------
*/
Route::middleware(['auth.session', 'peran:hrd'])->group(function() {

    // Dashboard HRD
    Route::get('/hrd/dashboard', [HRDController::class, 'dashboard'])->name('hrd.dashboard');

    // Data Pegawai
    Route::get('/hrd/data-pegawai', [HRDController::class, 'dataPegawai'])->name('hrd.data_pegawai');
    Route::get('/hrd/pegawai/tambah', [HRDController::class, 'tambahPegawai'])->name('hrd.pegawai.tambah');
    Route::post('/hrd/pegawai/store', [HRDController::class, 'storePegawai'])->name('hrd.pegawai.store');
    Route::get('/hrd/pegawai/edit/{id}', [HRDController::class, 'editPegawai'])->name('hrd.pegawai.edit');
    Route::post('/hrd/pegawai/update/{id}', [HRDController::class, 'updatePegawai'])->name('hrd.pegawai.update');
    Route::get('/hrd/pegawai/hapus/{id}', [HRDController::class, 'hapusPegawai'])->name('hrd.pegawai.hapus');

    // Riwayat Laporan
    Route::get('/hrd/riwayat-laporan', [HRDController::class, 'riwayatLaporan'])->name('hrd.riwayat_laporan');

    // Rekap Laporan
    Route::get('/hrd/rekap-laporan', [HRDController::class, 'rekapLaporan'])->name('hrd.rekap_laporan');
    Route::get('/hrd/rekap-laporan/tambah', [HRDController::class, 'tambahRekapLaporan'])->name('hrd.rekap_laporan.tambah');
    Route::post('/hrd/rekap-laporan/store', [HRDController::class, 'storeRekapLaporan'])->name('hrd.rekap_laporan.store');
    Route::get('/hrd/rekap-laporan/edit/{id_rekap}', [HRDController::class, 'editRekapLaporan'])->name('hrd.rekap_laporan.edit');
    Route::post('/hrd/rekap-laporan/update/{id_rekap}', [HRDController::class, 'updateRekapLaporan'])->name('hrd.rekap_laporan.update');
    Route::get('/hrd/rekap-laporan/hapus/{id_rekap}', [HRDController::class, 'hapusRekapLaporan'])->name('hrd.rekap_laporan.hapus');
});

/*
||--------------------------------------------------------------------------
|| Redirect root ke login
||--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

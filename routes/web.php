<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\PengumpulanDokumenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru\PengumpulanController as GuruPengumpulanController;
use App\Http\Controllers\Guru\ProfilController as GuruProfilController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,guru')
        ->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        // Modul Arsip Surat Existing
        Route::get('/surat-masuk/{surat_masuk}/preview', [SuratMasukController::class, 'preview'])->name('surat-masuk.preview');
        Route::get('/surat-masuk/{surat_masuk}/download', [SuratMasukController::class, 'download'])->name('surat-masuk.download');
        Route::resource('surat-masuk', SuratMasukController::class);

        Route::get('/surat-keluar/{surat_keluar}/preview', [SuratKeluarController::class, 'preview'])->name('surat-keluar.preview');
        Route::get('/surat-keluar/{surat_keluar}/download', [SuratKeluarController::class, 'download'])->name('surat-keluar.download');
        Route::resource('surat-keluar', SuratKeluarController::class);

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

        // Modul Admin Pengumpulan & Manajemen Guru
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::patch('/guru/{guru}/toggle-status', [GuruController::class, 'toggleStatus'])->name('guru.toggle-status');
            Route::patch('/guru/{guru}/reset-password', [GuruController::class, 'resetPassword'])->name('guru.reset-password');
            Route::resource('guru', GuruController::class)->except(['show']);

            Route::patch('/pengumpulan/{pengumpulan}/toggle-status', [PengumpulanDokumenController::class, 'toggleStatus'])->name('pengumpulan.toggle-status');
            Route::resource('pengumpulan', PengumpulanDokumenController::class);

            Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
            Route::get('/monitoring/pengumpulan/{pengumpulan}/guru/{guru}', [MonitoringController::class, 'show'])->name('monitoring.show');
            Route::patch('/monitoring/dokumen/{dokumenGuru}/verify', [MonitoringController::class, 'verify'])->name('monitoring.dokumen.verify');
            Route::get('/monitoring/dokumen/{dokumenGuru}/preview', [MonitoringController::class, 'preview'])->name('monitoring.dokumen.preview');
            Route::get('/monitoring/dokumen/{dokumenGuru}/download', [MonitoringController::class, 'download'])->name('monitoring.dokumen.download');
        });
    });

    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/pengumpulan', [GuruPengumpulanController::class, 'index'])->name('pengumpulan.index');
        Route::get('/pengumpulan/{pengumpulan}', [GuruPengumpulanController::class, 'show'])->name('pengumpulan.show');
        Route::post('/pengumpulan/{pengumpulan}/persyaratan/{persyaratan}/upload', [GuruPengumpulanController::class, 'upload'])->name('pengumpulan.upload');

        Route::get('/dokumen/{dokumenGuru}/preview', [GuruPengumpulanController::class, 'preview'])->name('dokumen.preview');
        Route::get('/dokumen/{dokumenGuru}/download', [GuruPengumpulanController::class, 'download'])->name('dokumen.download');

        Route::get('/riwayat', [GuruPengumpulanController::class, 'riwayat'])->name('riwayat');
        Route::get('/profil', [GuruProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [GuruProfilController::class, 'update'])->name('profil.update');
    });
});

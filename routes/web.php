<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Siswa\PrestasiController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

// Modul Publik (Tanpa Login)
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('public.tentang');
Route::get('/kurasi-ajang', [PublicController::class, 'kurasiAjang'])->name('public.kurasi');
Route::get('/verifikasi/{kode_tiket}', [PublicController::class, 'verifikasi'])
    ->where('kode_tiket', '(?![0-9]+$)[A-Za-z0-9\-]+')
    ->name('public.verifikasi');
Route::get('/klasemen', [PublicController::class, 'klasemen'])->name('public.klasemen');

// Area Terautentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul Ruang Siswa (dapat diakses siswa & admin untuk uji coba)
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi.index');
        Route::get('/prestasi/ajukan', [PrestasiController::class, 'create'])->name('prestasi.create');
        Route::post('/prestasi', [PrestasiController::class, 'store'])->name('prestasi.store');
        Route::get('/prestasi/cetak-cv', [PrestasiController::class, 'cetakCv'])->name('prestasi.cv');
        Route::get('/prestasi/{prestasi}', [PrestasiController::class, 'show'])->name('prestasi.show');
        Route::get('/prestasi/{prestasi}/edit', [PrestasiController::class, 'edit'])->name('prestasi.edit');
        Route::put('/prestasi/{prestasi}', [PrestasiController::class, 'update'])->name('prestasi.update');
    });

    // Modul Ruang Pembina & Kurator
    Route::middleware(['role:pembina|kurator|admin'])->prefix('verifikasi')->name('verifikasi.')->group(function () {
        Route::get('/', [VerifikasiController::class, 'index'])->name('index');
        Route::get('/{prestasi}', [VerifikasiController::class, 'show'])->whereNumber('prestasi')->name('show');
        Route::post('/{prestasi}/proses', [VerifikasiController::class, 'proses'])->whereNumber('prestasi')->name('proses');
    });

    // Modul Ruang Operator SIMT & Admin
    Route::middleware(['role:admin|kurator'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/ajang', [AdminController::class, 'ajangIndex'])->name('ajang.index');
        Route::post('/ajang', [AdminController::class, 'ajangStore'])->name('ajang.store');
        Route::patch('/ajang/{ajang}/verify', [AdminController::class, 'ajangVerify'])->name('ajang.verify');

        Route::get('/simt', [AdminController::class, 'simtIndex'])->name('simt.index');
        Route::post('/simt/{prestasi}', [AdminController::class, 'simtUpdate'])->name('simt.update');
        Route::get('/simt/export', [AdminController::class, 'simtExport'])->name('simt.export');

        Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('siswa.index');
        Route::post('/siswa/import', [AdminController::class, 'siswaImport'])->name('siswa.import');
    });
});

require __DIR__.'/auth.php';

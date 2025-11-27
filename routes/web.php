<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServicesController::class, 'index'])->name('services');

// Like artikel (public)
Route::post('/artikel/{id_artikel}/like', [ArtikelController::class, 'like'])->name('artikel.like');
Route::get('/artikel/{id_artikel}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/artikel/{id_artikel}/download', [ArtikelController::class, 'downloadPdf'])->name('artikel.download');
Route::get('/artikel/download/all', [ArtikelController::class, 'downloadAll'])->name('artikel.download.all');
Route::get('/kategori/{id}', [ArtikelController::class, 'kategori'])->name('kategori.show');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Dashboard routes
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/kategori', [DashboardController::class, 'storeKategori'])->name('admin.kategori.store');
    Route::put('/admin/kategori/{id}', [DashboardController::class, 'updateKategori'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [DashboardController::class, 'deleteKategori'])->name('admin.kategori.delete');
    Route::post('/admin/user', [DashboardController::class, 'storeUser'])->name('admin.user.store');
    Route::put('/admin/user/{id}', [DashboardController::class, 'updateUser'])->name('admin.user.update');
    Route::delete('/admin/user/{id}', [DashboardController::class, 'deleteUser'])->name('admin.user.delete');
    Route::post('/admin/artikel', [DashboardController::class, 'storeArtikel'])->name('admin.artikel.store');
    Route::put('/admin/artikel/{id}', [DashboardController::class, 'updateArtikel'])->name('admin.artikel.update');
    Route::post('/admin/artikel/{id}/approve', [DashboardController::class, 'approveArtikel'])->name('admin.artikel.approve');
    Route::post('/admin/artikel/{id}/reject', [DashboardController::class, 'rejectArtikel'])->name('admin.artikel.reject');
    Route::delete('/admin/artikel/{id}', [DashboardController::class, 'deleteArtikel'])->name('admin.artikel.delete');
    Route::post('/admin/laporan/export', [DashboardController::class, 'exportLaporan'])->name('admin.laporan.export');
    Route::get('/artikel/image/{filename}', [ArtikelController::class, 'showImage'])->name('artikel.image');
    Route::get('/test-admin', function () {
        return view('test-admin');
    })->name('test.admin');
    
    Route::get('/guru/dashboard', [GuruController::class, 'index'])->name('guru.dashboard');
    Route::post('/guru/artikel', [GuruController::class, 'store'])->name('guru.artikel.store');
    Route::put('/guru/artikel/{id}', [GuruController::class, 'update'])->name('guru.artikel.update');
    Route::delete('/guru/artikel/{id}', [GuruController::class, 'delete'])->name('guru.artikel.delete');
    
    Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
    Route::post('/siswa/artikel', [SiswaController::class, 'store'])->name('siswa.artikel.store');
    Route::put('/siswa/artikel/{id}', [SiswaController::class, 'update'])->name('siswa.artikel.update');
    Route::delete('/siswa/artikel/{id}', [SiswaController::class, 'delete'])->name('siswa.artikel.delete');
    
    // Komentar routes
    Route::post('/artikel/{id}/komentar', [ArtikelController::class, 'komentar'])->name('artikel.komentar');
    Route::delete('/komentar/{id}', [ArtikelController::class, 'hapusKomentar'])->name('komentar.hapus');
});

// Logout route (accessible for authenticated users)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
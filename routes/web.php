<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN PENGUNJUNG (Bisa diakses Publik tanpa login)
Route::get('/', [WargaController::class, 'landing'])->name('landing');

// --- TAMBAHAN ROUTE UNTUK HALAMAN MULTI-PAGE ---
Route::get('/profil', [WargaController::class, 'profil'])->name('profil');
Route::get('/visi-misi', [WargaController::class, 'visimisi'])->name('visimisi');
Route::get('/struktur', [WargaController::class, 'struktur'])->name('struktur');
Route::get('/kegiatan', [WargaController::class, 'kegiatan'])->name('kegiatan');
Route::get('/administrasi', [WargaController::class, 'administrasi'])->name('administrasi');
// ------------------------------------------------

// 2. HALAMAN DASHBOARD ADMIN (Hanya bisa diakses jika SUDAH LOGIN)
Route::middleware(['auth', 'verified'])->group(function () {

    // Redirect /dashboard ke /warga agar seragam
    Route::get('/dashboard', function () {
        return redirect()->route('warga.index');
    })->name('dashboard');

    // CRUD untuk data admin/pengurus
    Route::resource('warga', WargaController::class);

    // ================================================================
    // ROUTE BARU: Untuk update profil admin via Pop-up Modal
    // ================================================================
    Route::put('/admin/profile/update', [WargaController::class, 'updateProfile'])->name('admin.profile.update');

    // Fitur Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. ROUTE OTENTIKASI (Login, Logout, dll)
require __DIR__.'/auth.php';

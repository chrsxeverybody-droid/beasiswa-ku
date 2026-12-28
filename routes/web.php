<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;

// ========================================
// HALAMAN PUBLIK BEASISWA-KU
// ========================================

// Halaman utama
Route::get('/', function () {
    return view('public.home');
})->name('home');

// Halaman daftar beasiswa
Route::get('/beasiswa', function () {
    return view('public.beasiswa');
})->name('beasiswa.index');

feature/frontend
Route::get('/beasiswa/{id}', function ($id) {
    return view('public.detail', compact('id'));
})->name('beasiswa.show');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/dashboard', function () {
    return view('mahasiswa.dashboard');
})->name('mahasiswa.dashboard');
=======
// Halaman detail beasiswa
Route::get('/detail', function () {
    return view('public.detail');
});

// ========================================
// DASHBOARD MAHASISWA
// ========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('mahasiswa.dashboard');

});

// ========================================
// FITUR PENDAFTARAN MAHASISWA (C)
// ========================================

Route::middleware(['auth'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        // Menampilkan formulir pendaftaran
        Route::get('/pendaftaran', [
            PendaftaranController::class,
            'create'
        ])->name('pendaftaran');

        // Menyimpan pengajuan beasiswa
        Route::post('/pendaftaran', [
            PendaftaranController::class,
            'store'
        ])->name('pendaftaran.store');

        // Menampilkan riwayat pengajuan
        Route::get('/riwayat', [
            PendaftaranController::class,
            'riwayat'
        ])->name('riwayat');

        // Menampilkan detail pengajuan
        Route::get('/pendaftaran/{id}', [
            PendaftaranController::class,
            'show'
        ])->name('pendaftaran.detail');

        // Mengunggah dokumen revisi
        Route::post('/riwayat/{id}/revisi', [
            PendaftaranController::class,
            'revisi'
        ])->name('pendaftaran.revisi');

    });
main

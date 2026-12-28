
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

<<<<<<<<< Temporary merge branch 1
Route::middleware(['auth'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        // Menampilkan formulir pendaftaran
        Route::get('/pendaftaran',
            [PendaftaranController::class, 'create']
        )->name('pendaftaran');

        // Menyimpan pengajuan
        Route::post('/pendaftaran',
            [PendaftaranController::class, 'store']
        )->name('pendaftaran.store');

        // Melihat riwayat
        Route::get('/riwayat',
            [PendaftaranController::class, 'riwayat']
        )->name('riwayat');

        // Melihat detail pengajuan
        Route::get('/riwayat/{id}',
            [PendaftaranController::class, 'show']
        )->name('pendaftaran.detail');

        // Mengunggah dokumen revisi
        Route::post('/riwayat/{id}/revisi',
            [PendaftaranController::class, 'revisi']
        )->name('pendaftaran.revisi');

                // Halaman utama
        Route::get('/', function () {
            return redirect()->route('mahasiswa.riwayat');
        });

    });


=========
Route::get('/', function () {
    return view('welcome');
});

// Halaman daftar beasiswa
Route::get('/beasiswa', function () {
    return view('public.beasiswa');
});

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
});
>>>>>>>>> Temporary merge branch 2

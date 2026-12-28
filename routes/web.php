<?php

use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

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



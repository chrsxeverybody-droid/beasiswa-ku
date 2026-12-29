<?php

use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/riwayat', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran/{pendaftaran}/revisi', [PendaftaranController::class, 'revisi'])->name('pendaftaran.revisi');
    Route::get('/dokumen/{dokumen}', [PendaftaranController::class, 'unduh'])->name('dokumen.unduh');
});

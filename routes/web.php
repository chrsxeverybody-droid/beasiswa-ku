<?php

use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beasiswa', function () {
    return view('public.beasiswa');
});

Route::get('/detail', function () {
    return view('public.detail');
});

Route::get('/dashboard', function () {
    return view('mahasiswa.dashboard');
});

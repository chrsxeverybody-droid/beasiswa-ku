<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/beasiswa', function () {
    return view('public.beasiswa');
})->name('beasiswa.index');

Route::get('/beasiswa/{id}', function ($id) {
    return view('public.detail', compact('id'));
})->name('beasiswa.show');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/dashboard', function () {
    return view('mahasiswa.dashboard');
})->name('mahasiswa.dashboard');
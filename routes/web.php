<?php

use App\Http\Controllers\{TiketController as T, AdminController as A};
use Illuminate\Support\Facades\Route;

Route::get('/', [T::class, 'home']);
Route::get('/jadwal', [T::class, 'home']);
Route::get('/pesan/{id}', [T::class, 'pilih'])->middleware('auth');
Route::post('/pesan/{id}', [T::class, 'pesan'])->middleware('auth');
Route::get('/tiket-saya', [T::class, 'tiket']);
Route::post('/bayar/{kode}', [T::class, 'bayar'])->middleware('auth');
Route::get('/admin/login', [A::class, 'form']);
Route::post('/admin/login', [A::class, 'login'])->middleware('throttle:5,1');
Route::post('/admin/logout', [A::class, 'logout']);
Route::get('/admin', [A::class, 'dashboard']);
Route::post('/admin/jadwal', [A::class, 'tambah']);
Route::delete('/admin/jadwal/{id}', [A::class, 'hapus']);
Route::post('/admin/verifikasi/{id}', [A::class, 'verifikasi']);
Route::post('/cari', [T::class, 'cari'])->middleware('throttle:20,1');

use App\Http\Controllers\AkunController as U;

Route::get('/daftar', [U::class, 'formDaftar']);
Route::post('/daftar', [U::class, 'daftar'])->middleware('throttle:5,1');
Route::get('/masuk', [U::class, 'formMasuk'])->name('login');
Route::post('/masuk', [U::class, 'masuk'])->middleware('throttle:5,1');
Route::post('/keluar', [U::class, 'keluar']);

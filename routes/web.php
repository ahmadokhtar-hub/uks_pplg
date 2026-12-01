<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/kunjungan');
});

Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);
Route::get('/kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export-pdf');
Route::resource('kunjungan', KunjunganController::class);

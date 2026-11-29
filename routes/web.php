<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NilaiAkademikController;

Route::get('/profil', function () {
    return "Halaman Profil Mahasiswa";
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});
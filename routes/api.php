<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController; // Tambahkan ini

// Jalur API untuk Register dan Login (Tidak perlu token JWT)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Jalur API CRUD Mahasiswa (WAJIB pakai token JWT)
Route::middleware('auth:api')->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);      // Lihat semua
    Route::post('/mahasiswa', [MahasiswaController::class, 'store']);     // Tambah
    Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);  // Lihat satu
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);// Edit
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']); // Hapus
});
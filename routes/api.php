<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PesananController;
use App\Http\Controllers\Api\PaketLayananController;
use App\Http\Controllers\Api\KaryawanController;
use App\Http\Controllers\Api\BannerController;


// Auth (public)
Route::post('/auth/login',    [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/profile',      [AuthController::class, 'profile']);

    // Paket Layanan
    Route::get('/paket-layanan', [PaketLayananController::class, 'index']);

    // Pesanan
    Route::get('/pesanan',              [PesananController::class, 'index']);
    Route::post('/pesanan',             [PesananController::class, 'store']);
    Route::get('/pesanan/{id}',         [PesananController::class, 'show']);
    Route::post('/pesanan/{id}/status', [PesananController::class, 'updateStatus']);

    // Karyawan
    Route::get('/karyawan/pesanan',              [KaryawanController::class, 'pesananMasuk']);
    Route::post('/karyawan/pesanan/{id}/terima', [KaryawanController::class, 'terima']);
    Route::post('/karyawan/pesanan/{id}/status', [KaryawanController::class, 'updateStatus']);

    // Banner
    Route::get('/banners', [BannerController::class, 'index']);
});
<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobilController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TransaksiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Public API
Route::get('mobil', [MobilController::class, 'index']);

// Admin-only API (requires Sanctum auth )
Route::middleware(['auth:sanctum'])->group(function () {
    // Mobil CRUD except index (index is public)
    Route::apiResource('mobil', MobilController::class)->except(['index']);

    // Kategori CRUD
    Route::apiResource('kategori', KategoriController::class);

    // Payment CRUD
    Route::apiResource('payment', PaymentController::class);

    // Transaksi CRUD
    Route::apiResource('transaksi', TransaksiController::class);
});

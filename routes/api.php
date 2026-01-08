<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

// Endpoint Transaksi sesuai spesifikasi tugas [cite: 142]
Route::get('/transaksi', [OrderController::class, 'index']);      // GET seluruh data [cite: 143]
Route::post('/transaksi', [OrderController::class, 'store']);     // POST data baru [cite: 155]
Route::delete('/transaksi/{id}', [OrderController::class, 'destroy']); // DELETE data [cite: 172]
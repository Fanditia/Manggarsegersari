<?php

use App\Http\Controllers\MitraController;
use App\Http\Controllers\OutputPekerjaController;
use App\Http\Controllers\PekerjaController;
use App\Http\Controllers\ProductionStockController;
use App\Http\Controllers\PurchaseOrderController;
use Illuminate\Support\Facades\Route;

// API GET
Route::get('/output-pekerja', [OutputPekerjaController::class, 'apiIndex']);
Route::get('/pekerja', [PekerjaController::class, 'apiIndex']);
Route::get('/mitra', [MitraController::class, 'apiIndex']);
Route::get('/produksi-harian', [ProductionStockController::class, 'apiIndex']);
Route::get('/purchase-orders', [PurchaseOrderController::class, 'apiIndex']);
Route::get('/hasil-oven', [PurchaseOrderController::class, 'apiIndex']);
Route::get('/transaksi-keuangan', [PurchaseOrderController::class, 'apiIndex']);

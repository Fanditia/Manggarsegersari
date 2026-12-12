<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\KategoriTransaksiController;

// API GET
Route::get('/produk', [ProdukController::class, 'apiIndex']);
Route::get('/mitra', [MitraController::class, 'apiIndex']);
Route::get('/kategori-transaksi', [KategoriTransaksiController::class, 'apiIndex']);
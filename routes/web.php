<?php
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\KategoriTransaksiController;
use App\Http\Controllers\PekerjaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');


// Route M2
Route::resource('produk', ProdukController::class);
Route::resource('mitra', MitraController::class);
Route::resource('kategori-transaksi', KategoriTransaksiController::class);
Route::resource('pekerja', PekerjaController::class);

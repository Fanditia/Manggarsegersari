<?php

use App\Http\Controllers\MitraController;
use App\Http\Controllers\OutputPekerjaController;
use App\Http\Controllers\PekerjaController;
use Illuminate\Support\Facades\Route;

// API GET
Route::get('/output-pekerja', [OutputPekerjaController::class, 'apiIndex']);
Route::get('/pekerja', [PekerjaController::class, 'apiIndex']);
Route::get('/mitra', [MitraController::class, 'apiIndex']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);

Route::resource('pelanggan', PelangganController::class);
Route::resource('paket', PaketController::class);
Route::resource('petugas', PetugasController::class);
Route::resource('status', StatusController::class);
Route::resource('transaksi', TransaksiController::class);

Route::get('/admin', [DashboardController::class, 'index']);
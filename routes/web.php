<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MakananController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;

// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
});

// CRUD Routes
Route::resource('makanan', MakananController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('supplier', SupplierController::class);

<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/barang');

Route::resource('barang', BarangController::class);
Route::resource('kategori', KategoriController::class)->except(['show', 'create', 'edit']);

Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');

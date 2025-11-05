<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('barang.index');
});

Route::resources([
    'barang' => BarangController::class,
    'kategori' => KategoriController::class,
    'karyawan' => KaryawanController::class,
    'transaksi' => TransaksiController::class,
]);

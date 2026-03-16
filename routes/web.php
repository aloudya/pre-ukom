<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;

Route::prefix('/')->group(function () {
    Route::get('/', [DataBarangController::class, 'listBarang'])->name('list-barang');
    Route::get('/tambah-barang', [DataBarangController::class, 'tambahBarang'])->name('tambah-barang');
    Route::post('/tambah-barang', [DataBarangController::class, 'simpanBarang'])->name('simpan-barang');
    Route::get('/edit-barang/{id_barang}', [DataBarangController::class, 'editBarang'])->name('edit-barang');
    Route::put('/edit-barang/{id_barang}', [DataBarangController::class, 'updateBarang'])->name('update-barang');
    Route::post('/edit-barang/{id_barang}', [DataBarangController::class, 'updateBarang'])->name('update-barang');
    Route::delete('/{id_barang}', [DataBarangController::class, 'hapusBarang'])->name('hapus-barang');
    Route::post('/{id_barang}', [DataBarangController::class, 'hapusBarang'])->name('hapus-barang');
    Route::get('detail-barang/{id_barang}', [DataBarangController::class, 'detailBarang'])->name('detail-barang');

});


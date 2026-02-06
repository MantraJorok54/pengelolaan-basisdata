<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pelanggan;
use App\Http\Controllers\Penjualan;
use App\Http\Controllers\Produk;

Route::get('/', [Penjualan::class, 'halaman']);

Route ::get('/pelanggan' , function() {
    return view('pelanggan');
})->name('form.pelanggan');

Route::post('/input/proses', [Pelanggan::class, 'proses_data_pelanggan'])->name('insert');

Route::get('/datapelanggan', [Pelanggan::class, 'lihat_data_pelanggan'])->name('read');  

Route::get('/datapelanggan/{id}', [Pelanggan::class, 'form_edit_pelanggan'])->name('edit');

Route::get('/datapelanggan/hapus/{id}', [Pelanggan::class, 'hapus_data_pelanggan'])->name('delete');

Route::post('/datapelanggan/edit/{id}', [Pelanggan::class, 'update_data_pelanggan'])->name('update');

Route::get('/produk', function() {
    return view('produk');
})->name('form.produk');

Route::post('/produk/proses', [Produk::class, 'proses_data_produk'])->name('insert.produk');

Route::get('/dataproduk', [Produk::class, 'lihat_data_produk'])->name('read.produk');

Route::get('/dataproduk/{id}', [Produk::class, 'form_edit_produk'])->name('edit.produk');

Route::get('/dataproduk/hapus/{id}', [Produk::class, 'hapus_data_produk'])->name('delete.produk');

Route::post('/dataproduk/edit/{id}', [Produk::class, 'update_data_produk'])->name('update.produk');

Route::get('/penjualan', [Penjualan::class, 'index'])->name('form.penjualan');

Route::post('/penjualan/proses', [Penjualan::class, 'proses_data_penjualan'])->name('insert.penjualan');

Route::get('/datapenjualan', [Penjualan::class, 'lihat_data_penjualan'])->name('read.penjualan');

Route::get('/datapenjualan/{id}', [Penjualan::class, 'form_edit_penjualan'])->name('edit.penjualan');

Route::get('/datapenjualan/hapus/{id}', [Penjualan::class, 'hapus_data_penjualan'])->name('delete.penjualan');

Route::post('/datapenjualan/edit/{id}', [Penjualan::class, 'update_data_penjualan'])->name('update.penjualan');
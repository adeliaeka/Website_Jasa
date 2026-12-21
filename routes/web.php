
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengelolaanPesananController;

// HALAMAN UTAMA
Route::view('/', 'beranda');
Route::view('/layanan', 'layanan')->name('penyediaan');
Route::view('/tentang', 'tentang');
Route::view('/kontak', 'kontak');
Route::view('/penyediaan', 'penyediaan');

// FITUR KONSULTASI PELANGGAN
Route::get('/konsultasi', [PengelolaanPesananController::class, 'formKonsultasi'])
    ->name('konsultasi.form');

Route::post('/konsultasi', [PengelolaanPesananController::class, 'simpanKonsultasi'])
    ->name('konsultasi.simpan');

// FITUR PEMESANAN JASA
Route::get('/pesan-jasa', [PengelolaanPesananController::class, 'formPesanan'])
    ->name('pesanan.form');

Route::post('/pesan-jasa', [PengelolaanPesananController::class, 'simpanPesanan'])
    ->name('pesanan.simpan');

// HALAMAN ADMIN PENGELOLAAN PESANAN
Route::get('/admin/pengelolaan-pesanan', [PengelolaanPesananController::class, 'adminIndex'])
    ->name('admin.pesanan');

// UPDATE DATA KONSULTASI
Route::put('/admin/konsultasi/{konsultasi}', [PengelolaanPesananController::class, 'updateKonsultasi'])
    ->name('admin.konsultasi.update');

// UPDATE DATA PESANAN
Route::put('/admin/pesanan/{pesanan}', [PengelolaanPesananController::class, 'updatePesanan'])
    ->name('admin.pesanan.update');

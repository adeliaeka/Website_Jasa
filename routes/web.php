
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;

// ================================
// HALAMAN UTAMA
// ================================

Route::view('/', 'beranda')->name('beranda');

Route::view('/layanan', 'layanan')->name('layanan');

Route::view('/tentang', 'tentang')->name('tentang');

Route::view('/kontak', 'kontak')->name('kontak');

Route::view('/penyediaan', 'penyediaan')->name('penyediaan');


// ================================
// DETAIL LAYANAN
// ================================

Route::get('/detail/{id}', [PelangganController::class, 'detail'])
    ->name('pelanggan.detail');


// ================================
// KONSULTASI PELANGGAN
// ================================

Route::get('/konsultasi', [PelangganController::class, 'konsultasi'])
    ->name('pelanggan.konsultasi');

Route::post('/konsultasi', [PelangganController::class, 'simpanKonsultasi'])
    ->name('pelanggan.konsultasi.simpan');


// ================================
// PEMESANAN JASA
// ================================

Route::get('/pemesanan', [PelangganController::class, 'pemesanan'])
    ->name('pelanggan.pemesanan');

Route::post('/pemesanan', [PelangganController::class, 'simpanPemesanan'])
    ->name('pelanggan.pemesanan.simpan');


// ================================
// RIWAYAT PEMESANAN
// ================================

Route::get('/riwayat-pemesanan', [PelangganController::class, 'riwayat'])
    ->name('pelanggan.riwayat');

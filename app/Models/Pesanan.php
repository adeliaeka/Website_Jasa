<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'email',
        'no_hp',
        'layanan',
        'detail_pesanan',
        'tanggal_pesanan',
        'nama_penyedia',
        'kontak_penyedia',
        'catatan_admin',
        'konfirmasi',
        'status',
    ];

    protected $casts = [
        'tanggal_pesanan' => 'date',
    ];
}
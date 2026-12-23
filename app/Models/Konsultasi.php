<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'email',
        'no_hp',
        'layanan',
        'pesan',
        'status',
        'catatan_admin',
    ];
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    // Data layanan
    private function dataLayanan()
    {
        return [
            1 => [
                'nama' => 'Jasa Desain Grafis',
                'kategori' => 'Desain',
                'deskripsi' => 'Layanan pembuatan desain logo, poster, banner, dan kebutuhan promosi.',
                'harga' => 150000,
                'penyedia' => 'Tim Desain Profesional',
                'pekerjaan' => ['Desain Logo', 'Desain Poster', 'Desain Banner']
            ],
            2 => [
                'nama' => 'Jasa Pembuatan Website',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Layanan pembuatan website untuk bisnis, organisasi, dan kebutuhan pribadi.',
                'harga' => 500000,
                'penyedia' => 'Tim Web Developer',
                'pekerjaan' => ['Website Profil', 'Website Bisnis', 'Website Portofolio']
            ],
            3 => [
                'nama' => 'Jasa Fotografi',
                'kategori' => 'Fotografi',
                'deskripsi' => 'Layanan dokumentasi foto untuk acara, produk, dan kebutuhan pribadi.',
                'harga' => 250000,
                'penyedia' => 'Tim Fotografer',
                'pekerjaan' => ['Foto Produk', 'Dokumentasi Acara', 'Foto Profesional']
            ],
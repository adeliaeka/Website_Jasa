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
             4 => [
                'nama' => 'Jasa Penulisan Artikel',
                'kategori' => 'Penulisan',
                'deskripsi' => 'Layanan pembuatan artikel, konten, dan penulisan digital.',
                'harga' => 100000,
                'penyedia' => 'Tim Content Writer',
                'pekerjaan' => ['Artikel Blog', 'Konten Website', 'Deskripsi Produk']
            ],
        ];
    }

    // Halaman detail layanan
    public function detail($id)
    {
        $layanan = $this->dataLayanan()[$id] ?? abort(404);

        return view('pelanggan.detail', compact('layanan'));
    }

    // Halaman konsultasi
    public function konsultasi()
    {
        return view('pelanggan.konsultasi');
    }

    // Proses konsultasi
    public function kirimKonsultasi(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'whatsapp' => 'required|string|max:20',
            'kategori' => 'required',
            'pertanyaan' => 'required|string|max:1000',
        ]);

        $konsultasi = session()->get('konsultasi', []);

        $konsultasi[] = [
            'kode' => 'KSL-' . strtoupper(Str::random(6)),
            'nama' => $request->nama,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'kategori' => $request->kategori,
            'pertanyaan' => $request->pertanyaan,
            'tanggal' => now()->format('d-m-Y'),
        ];

        session()->put('konsultasi', $konsultasi);

        return redirect()->route('pelanggan.konsultasi')
            ->with('success', 'Konsultasi berhasil dikirim!');
    }

    // Halaman pemesanan
    public function pemesanan(Request $request)
    {
        $layanans = $this->dataLayanan();
        $id = $request->query('layanan');

        return view('pelanggan.pemesanan', compact('layanans', 'id'));
    }

    // Proses pemesanan
    public function simpanPemesanan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'email' => 'required|email',
            'layanan_id' => 'required|integer',
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu' => 'required',
            'alamat' => 'required|string|max:500',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $layanans = $this->dataLayanan();

        if (!isset($layanans[$request->layanan_id])) {
            return back()->withErrors([
                'layanan_id' => 'Layanan tidak ditemukan.'
            ])->withInput();
        }
        $layanan = $layanans[$request->layanan_id];

        $pesanan = session()->get('pemesanan', []);

        $pesanan[] = [
            'kode' => 'PSN-' . strtoupper(Str::random(6)),
            'nama' => $request->nama,
            'whatsapp' => $request->whatsapp,
            'email' => $request->email,
            'layanan' => $layanan['nama'],
            'layanan_id' => $request->layanan_id,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'harga' => $layanan['harga'],
            'status' => 'Menunggu Konfirmasi',
        ];

        session()->put('pemesanan', $pesanan);

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Pemesanan berhasil dibuat!');
    }

    // Halaman riwayat
    public function riwayat()
    {
        $pesanan = session()->get('pemesanan', []);

        return view('pelanggan.riwayat', compact('pesanan'));
    }

    // Batalkan pesanan
    public function batalkan($kode)
    {
        $pesanan = session()->get('pemesanan', []);

        foreach ($pesanan as $key => $item) {
            if ($item['kode'] === $kode) {
                if ($item['status'] === 'Menunggu Konfirmasi') {
                    $pesanan[$key]['status'] = 'Dibatalkan';
                }
            }
        }

        session()->put('pemesanan', $pesanan);

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Status pemesanan berhasil diperbarui.');
    }
}
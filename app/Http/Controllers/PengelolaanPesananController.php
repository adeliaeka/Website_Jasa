<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PengelolaanPesananController extends Controller
{
    // Menampilkan formulir konsultasi
    public function formKonsultasi()
    {
        return view('pesanan.konsultasi');
    }

    // Menyimpan konsultasi pelanggan
    public function simpanKonsultasi(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        Konsultasi::create($data);

        return redirect()
            ->route('konsultasi.form')
            ->with('success', 'Konsultasi berhasil dikirim.');
    }

    // Menampilkan formulir pemesanan
    public function formPesanan(Request $request)
    {
        return view('pesanan.buat', [
            'layananDipilih' => $request->query('layanan')
        ]);
    }

    // Menyimpan pesanan pelanggan
    public function simpanPesanan(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan' => 'required|string|max:255',
            'detail_pesanan' => 'required|string',
            'tanggal_pesanan' => 'nullable|date',
        ]);

        Pesanan::create($data);

        return redirect()
            ->route('pesanan.form')
            ->with('success', 'Pesanan berhasil dikirim.');
    }

    // Menampilkan data konsultasi dan pesanan untuk admin
    public function adminIndex()
    {
        return view('pesanan.admin', [
            'konsultasis' => Konsultasi::latest()->get(),
            'pesanans' => Pesanan::latest()->get(),
        ]);
    }

    // Mengubah status konsultasi
    public function updateKonsultasi(
        Request $request,
        Konsultasi $konsultasi
    ) {
        $data = $request->validate([
            'status' => 'required|in:Baru,Diproses,Selesai',
            'catatan_admin' => 'nullable|string',
        ]);

        $konsultasi->update($data);

        return back()->with(
            'success',
            'Data konsultasi berhasil diperbarui.'
        );
    }

    // Mengubah informasi dan status pesanan
    public function updatePesanan(
        Request $request,
        Pesanan $pesanan
    ) {
        $data = $request->validate([
            'nama_penyedia' => 'nullable|string|max:255',
            'kontak_penyedia' => 'nullable|string|max:30',
            'catatan_admin' => 'nullable|string',
            'konfirmasi' => 'required|in:Menunggu,Diterima,Ditolak',
            'status' => 'required|in:Menunggu,Diproses,Dikerjakan,Selesai,Dibatalkan',
        ]);

        $pesanan->update($data);

        return back()->with(
            'success',
            'Data pesanan berhasil diperbarui.'
        );
    }
}

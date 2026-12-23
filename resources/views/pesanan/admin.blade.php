
@extends('layouts.app')

@section('content')

<style>
    .admin-pesanan {
        max-width: 1200px;
        margin: 35px auto;
        padding: 20px;
        color: white;
    }

    .admin-pesanan h2 {
        color: #c4a5ff;
        margin-bottom: 20px;
    }

    .admin-pesanan h3 {
        color: #c4a5ff;
        margin-top: 35px;
    }

    .tabel-wrapper {
        overflow-x: auto;
        background: #1c1840;
        padding: 15px;
        border-radius: 12px;
        margin-top: 15px;
    }

    .admin-pesanan table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .admin-pesanan th,
    .admin-pesanan td {
        padding: 12px;
        border: 1px solid #51447e;
        text-align: left;
        vertical-align: top;
    }

    .admin-pesanan th {
        background: #30265c;
        color: #e2d5ff;
    }

    .admin-pesanan input,
    .admin-pesanan select,
    .admin-pesanan textarea {
        width: 100%;
        padding: 9px;
        margin: 5px 0;
        border: 1px solid #51447e;
        border-radius: 6px;
        background: #12102b;
        color: white;
        box-sizing: border-box;
    }

    .admin-pesanan button,
    .tombol-wa {
        display: inline-block;
        padding: 9px 13px;
        border: none;
        border-radius: 6px;
        background: #7c3aed;
        color: white;
        cursor: pointer;
        text-decoration: none;
        margin-top: 5px;
    }

    .tombol-wa {
        background: #168b55;
    }

    .pesan-sukses {
        padding: 12px;
        background: #176b45;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .kosong {
        text-align: center;
        padding: 20px;
        color: #c5bddb;
    }
</style>

<div class="admin-pesanan">

    <h2>Pengelolaan Pesanan</h2>

    @if(session('success'))
        <div class="pesan-sukses">
            {{ session('success') }}
        </div>
    @endif

    {{-- DATA KONSULTASI --}}
    <h3>Data Konsultasi Pelanggan</h3>

    <div class="tabel-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Kontak</th>
                    <th>Layanan</th>
                    <th>Pesan</th>
                    <th>Pengelolaan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($konsultasis as $index => $konsultasi)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $konsultasi->nama_pelanggan }}
                        </td>

                        <td>
                            {{ $konsultasi->email }}<br>
                            {{ $konsultasi->no_hp }}
                        </td>

                        <td>{{ $konsultasi->layanan }}</td>

                        <td>{{ $konsultasi->pesan }}</td>

                        <td>
                            <form action="{{ route('admin.konsultasi.update', $konsultasi->id) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <label>Status Konsultasi</label>
                                <select name="status" required>
                                    <option value="Baru"
                                        {{ $konsultasi->status == 'Baru' ? 'selected' : '' }}>
                                        Baru
                                    </option>

                                    <option value="Diproses"
                                        {{ $konsultasi->status == 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $konsultasi->status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>

                                <label>Catatan Admin</label>
                                <textarea name="catatan_admin" rows="3">{{ $konsultasi->catatan_admin }}</textarea>

                                <button type="submit">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada data konsultasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- DATA PESANAN --}}
    <h3>Data Pesanan Pelanggan</h3>

    <div class="tabel-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Detail Pesanan</th>
                    <th>Penyedia Jasa</th>
                    <th>Konfirmasi dan Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanans as $index => $pesanan)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $pesanan->nama_pelanggan }}</strong><br>
                            {{ $pesanan->email }}<br>
                            {{ $pesanan->no_hp }}
                        </td>

                        <td>
                            <strong>{{ $pesanan->layanan }}</strong><br>
                            {{ $pesanan->detail_pesanan }}<br>

                            Tanggal:
                            {{ $pesanan->tanggal_pesanan
                                ? $pesanan->tanggal_pesanan->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <form action="{{ route('admin.pesanan.update', $pesanan->id) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <label>Nama Penyedia</label>
                                <input type="text"
                                       name="nama_penyedia"
                                       value="{{ $pesanan->nama_penyedia }}">

                                <label>Nomor WhatsApp Penyedia</label>
                                <input type="text"
                                       name="kontak_penyedia"
                                       value="{{ $pesanan->kontak_penyedia }}"
                                       placeholder="Contoh: 081234567890">

                                <label>Catatan Admin</label>
                                <textarea name="catatan_admin" rows="2">{{ $pesanan->catatan_admin }}</textarea>

                                <label>Konfirmasi Pesanan</label>
                                <select name="konfirmasi" required>
                                    @foreach(['Menunggu', 'Diterima', 'Ditolak'] as $pilihan)
                                        <option value="{{ $pilihan }}"
                                            {{ $pesanan->konfirmasi == $pilihan ? 'selected' : '' }}>
                                            {{ $pilihan }}
                                        </option>
                                    @endforeach
                                </select>

                                <label>Status Pesanan</label>
                                <select name="status" required>
                                    @foreach(['Menunggu', 'Diproses', 'Dikerjakan', 'Selesai', 'Dibatalkan'] as $pilihan)
                                        <option value="{{ $pilihan }}"
                                            {{ $pesanan->status == $pilihan ? 'selected' : '' }}>
                                            {{ $pilihan }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit">
                                    Simpan Perubahan
                                </button>
                            </form>

                            @php
                                $nomorWA = preg_replace(
                                    '/\D/',
                                    '',
                                    $pesanan->kontak_penyedia ?? ''
                                );

                                if (str_starts_with($nomorWA, '0')) {
                                    $nomorWA = '62' . substr($nomorWA, 1);
                                }
                            @endphp

                            @if($nomorWA)
                                <a class="tombol-wa"
                                   href="https://wa.me/{{ $nomorWA }}"
                                   target="_blank">
                                    Hubungi Penyedia
                                </a>
                            @endif
                        </td>

                        <td>
                            <strong>Konfirmasi:</strong><br>
                            {{ $pesanan->konfirmasi }}<br><br>

                            <strong>Status:</strong><br>
                            {{ $pesanan->status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="kosong">
                            Belum ada data pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Pesan Jasa - JasaKita')

@section('content')

<style>
    .form-container {
        max-width: 700px;
        margin: 30px auto;
        padding: 30px;
        background: #1c1840;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .form-container h2 {
        color: #c4a5ff;
        text-align: center;
        margin-bottom: 10px;
    }

    .form-container p {
        color: #c5bddb;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: white;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #51447d;
        border-radius: 7px;
        background: #12102b;
        color: white;
    }

    .form-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .btn-kirim {
        width: 100%;
        padding: 13px;
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 7px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-kirim:hover {
        background: #6d28d9;
    }

    .alert-success {
        background: #14532d;
        color: #dcfce7;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #7f1d1d;
        color: #fee2e2;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 18px;
    }
</style>

<div class="form-container">

    <h2>Formulir Pemesanan Jasa</h2>
    <p>Isi data berikut untuk melakukan pemesanan layanan JasaKita.</p>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pesanan.simpan') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan"
                value="{{ old('nama_pelanggan') }}"
                placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp"
                value="{{ old('no_hp') }}"
                placeholder="Contoh: 081234567890" required>
        </div>

        <div class="form-group">
            <label>Pilih Layanan</label>
            <select name="layanan" required>
                <option value="">-- Pilih Layanan --</option>
                <option value="Pembuatan Website"
                    {{ old('layanan', $layananDipilih) == 'Pembuatan Website' ? 'selected' : '' }}>
                    Pembuatan Website
                </option>
                <option value="Desain Grafis"
                    {{ old('layanan', $layananDipilih) == 'Desain Grafis' ? 'selected' : '' }}>
                    Desain Grafis
                </option>
                <option value="Servis Komputer"
                    {{ old('layanan', $layananDipilih) == 'Servis Komputer' ? 'selected' : '' }}>
                    Servis Komputer
                </option>
                <option value="Instalasi Jaringan"
                    {{ old('layanan', $layananDipilih) == 'Instalasi Jaringan' ? 'selected' : '' }}>
                    Instalasi Jaringan
                </option>
                <option value="Lainnya"
                    {{ old('layanan', $layananDipilih) == 'Lainnya' ? 'selected' : '' }}>
                    Lainnya
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Detail Pesanan</label>
            <textarea name="detail_pesanan"
                placeholder="Jelaskan kebutuhan jasa yang ingin dipesan..."
                required>{{ old('detail_pesanan') }}</textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Pesanan</label>
            <input type="date" name="tanggal_pesanan"
                value="{{ old('tanggal_pesanan') }}">
        </div>

        <button type="submit" class="btn-kirim">
            Kirim Pesanan
        </button>
    </form>

</div>

@endsection

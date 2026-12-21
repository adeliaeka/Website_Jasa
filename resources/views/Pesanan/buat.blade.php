
@extends('layouts.app')

@section('content')

<style>
    .pesanan-container {
        max-width: 700px;
        margin: 40px auto;
        padding: 30px;
        background: #1c1840;
        border-radius: 15px;
        color: white;
    }

    .pesanan-container h2 {
        text-align: center;
        color: #c4a5ff;
        margin-bottom: 25px;
    }

    .pesanan-container label {
        display: block;
        margin: 15px 0 7px;
    }

    .pesanan-container input,
    .pesanan-container textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #51447e;
        border-radius: 8px;
        background: #12102b;
        color: white;
        box-sizing: border-box;
    }

    .pesanan-container button {
        width: 100%;
        margin-top: 20px;
        padding: 13px;
        border: none;
        border-radius: 8px;
        background: #7c3aed;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .pesan-sukses {
        padding: 12px;
        background: #176b45;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .error {
        color: #ffaaaa;
    }
</style>

<div class="pesanan-container">

    <h2>Formulir Pemesanan Jasa</h2>

    @if(session('success'))
        <div class="pesan-sukses">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pesanan.simpan') }}" method="POST">
        @csrf

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan"
               value="{{ old('nama_pelanggan') }}" required>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
               value="{{ old('no_hp') }}" required>

        <label>Layanan yang Dipesan</label>
        <input type="text" name="layanan"
               value="{{ old('layanan', $layananDipilih ?? '') }}" required>

        <label>Detail Pesanan</label>
        <textarea name="detail_pesanan" rows="5" required>{{ old('detail_pesanan') }}</textarea>

        <label>Tanggal Pesanan</label>
        <input type="date" name="tanggal_pesanan"
               value="{{ old('tanggal_pesanan') }}">

        <button type="submit">Kirim Pesanan</button>
    </form>

</div>

@endsection

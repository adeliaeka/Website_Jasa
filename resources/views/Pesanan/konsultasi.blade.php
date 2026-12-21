
@extends('layouts.app')

@section('content')
<style>
    .konsultasi-container {
        max-width: 700px;
        margin: 40px auto;
        padding: 30px;
        background: #1c1840;
        border-radius: 15px;
        color: white;
    }

    .konsultasi-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #c4a5ff;
    }

    .konsultasi-container label {
        display: block;
        margin: 15px 0 7px;
    }

    .konsultasi-container input,
    .konsultasi-container textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #51447e;
        border-radius: 8px;
        background: #12102b;
        color: white;
        box-sizing: border-box;
    }

    .konsultasi-container button {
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
        font-size: 13px;
    }
</style>

<div class="konsultasi-container">
    <h2>Konsultasi Pelanggan</h2>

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

    <form action="{{ route('konsultasi.simpan') }}" method="POST">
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

        <label>Layanan yang Ingin Ditanyakan</label>
        <input type="text" name="layanan"
               value="{{ old('layanan') }}" required>

        <label>Pesan Konsultasi</label>
        <textarea name="pesan" rows="5" required>{{ old('pesan') }}</textarea>

        <button type="submit">Kirim Konsultasi</button>
    </form>
</div>
@endsection

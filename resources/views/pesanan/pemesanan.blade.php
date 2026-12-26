@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card shadow-sm border-0 p-4">

                <h2>Form Pemesanan Jasa</h2>
                <p class="text-muted">
                    Lengkapi data berikut untuk melakukan pemesanan.
                </p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        Periksa kembali data pemesanan.
                    </div>
                @endif

                <form action="{{ route('pelanggan.pemesanan.simpan') }}"
                      method="POST">

                    @csrf

                    <h5 class="mb-3">Data Pelanggan</h5>

                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama"
                               class="form-control"
                               value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp"
                               class="form-control"
                               value="{{ old('whatsapp') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <hr>

                    <h5 class="mb-3">Detail Pemesanan</h5>

                    <div class="mb-3">
                        <label class="form-label">Pilih Layanan</label>

                        <select name="layanan_id" id="layanan"
                                class="form-select" required>

                            <option value="">Pilih Layanan Jasa</option>

                            @foreach($layanans as $key => $layanan)
                                <option value="{{ $key }}"
                                    data-harga="{{ $layanan['harga'] }}"
                                    {{ old('layanan_id', $id) == $key ? 'selected' : '' }}>

                                    {{ $layanan['nama'] }}
                                </option>
                            @endforeach
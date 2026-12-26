
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ url('/penyediaan') }}" class="btn btn-outline-secondary">
            ← Kembali ke Layanan
        </a>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <div class="row">

            <div class="col-md-5 mb-3">
                <div class="bg-light rounded p-5 text-center">
                    <h1>🛠️</h1>
                    <h5>{{ $layanan['kategori'] }}</h5>
                </div>
            </div>

            <div class="col-md-7">
                <span class="badge bg-primary">
                    {{ $layanan['kategori'] }}
                </span>

                <h2 class="mt-3">{{ $layanan['nama'] }}</h2>

                <p class="text-muted">
                    {{ $layanan['deskripsi'] }}
                </p>

                <h4 class="text-primary">
                    Rp{{ number_format($layanan['harga'], 0, ',', '.') }}
                </h4>

                <hr>

                <h5>Pekerjaan yang Tersedia</h5>

                <ul>
                    @foreach($layanan['pekerjaan'] as $pekerjaan)
                        <li>{{ $pekerjaan }}</li>
                    @endforeach
                </ul>

                <p>
                    <strong>Penyedia Jasa:</strong>
                    {{ $layanan['penyedia'] }}
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('pelanggan.konsultasi') }}"
                       class="btn btn-outline-primary">
                        Konsultasi
                    </a>

                    <a href="{{ route('pelanggan.pemesanan', ['layanan' => request()->route('id')]) }}"
                       class="btn btn-primary">
                        Pesan Sekarang
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection

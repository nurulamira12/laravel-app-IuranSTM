@extends('layouts.dashboard')

@section('content')
    <h2>Dashboard</h2>

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Selamat datang di Sistem Iuran STM Medan Labuhan.
    </div>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Warga</h5>
                    <h2>{{ $totalWarga }}</h2>
                    <small>Aktif: {{ $wargaAktif }}</small>
                    <div class="mt-2">
                        <a href="{{ url('warga') }}" class="text-white">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #6f42c1;">
                <div class="card-body">
                    <h5 class="card-title">Jenis Iuran</h5>
                    <h2>{{ $totalJenisIuran }}</h2>
                    <small>Tipe Iuran</small>
                    <div class="mt-2">
                        <a href="{{ url('jenis-iuran') }}" class="text-white">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #0d6efd;">
                <div class="card-body">
                    <h5 class="card-title">Total Pembayaran</h5>
                    <h2>{{ $totalPembayaran }}</h2>
                    <small>Transaksi</small>
                    <div class="mt-2">
                        <a href="{{ url('pembayaran') }}" class="text-white">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #dc3545;">
                <div class="card-body">
                    <h5 class="card-title">Total Pemasukan</h5>
                    <h2>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
                    <small>Semua Periode</small>
                    <div class="mt-2">
                        <a href="{{ url('laporan') }}" class="text-white">Lihat Laporan →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card" style="background-color: #6c1a1a; color: white;">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-file-earmark-text"></i> Laporan
                    </h5>
                    <p>Lihat Laporan Lengkap</p>
                    <a href="{{ url('laporan') }}" class="btn btn-light">Buka Laporan →</a>
                </div>
            </div>
        </div>
    </div>
@endsection
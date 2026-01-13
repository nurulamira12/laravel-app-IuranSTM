@extends('layouts.dashboard')

@section('content')
    <h2>Laporan Pembayaran</h2>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ url('laporan') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" 
                               value="{{ request('tanggal_mulai') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control" 
                               value="{{ request('tanggal_akhir') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Belum Lunas" {{ request('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filter
                            </button>
                            <a href="{{ url('laporan') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Total Pemasukan</h5>
            <h3 class="text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Warga</th>
                            <th>Jenis Iuran</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ date('d/m/Y', strtotime($row->pembayaran_tanggal)) }}</td>
                                <td>{{ $row->warga->warga_nama }}</td>
                                <td>{{ $row->jenisIuran->jenis_iuran_nama }}</td>
                                <td>{{ $row->pembayaran_periode }}</td>
                                <td>Rp {{ number_format($row->pembayaran_nominal, 0, ',', '.') }}</td>
                                <td>
                                    @if($row->pembayaran_status == 'Lunas')
                                        <span class="badge bg-success">{{ $row->pembayaran_status }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $row->pembayaran_status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.dashboard')

@section('content')
    <h2>Data Pembayaran</h2>

    <a href="{{ url('pembayaran/create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Pembayaran Baru
    </a>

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
                            <th>Keterangan</th>
                            <th>Aksi</th>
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
                                <td>
                                    <a href="{{ url('pembayaran/' . $row->pembayaran_id . '/edit') }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ url('pembayaran/' . $row->pembayaran_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
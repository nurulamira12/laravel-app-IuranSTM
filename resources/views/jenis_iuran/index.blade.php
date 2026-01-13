@extends('layouts.dashboard')

@section('content')
    <h2>Data Jenis Iuran</h2>

    <a href="{{ url('jenis-iuran/create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Jenis Iuran Baru
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis Iuran</th>
                        <th>Nominal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row->jenis_iuran_nama }}</td>
                            <td>Rp {{ number_format($row->jenis_iuran_nominal, 0, ',', '.') }}</td>
                            <td>{{ $row->jenis_iuran_deskripsi ?? '-' }}</td>
                            <td>
                                <a href="{{ url('jenis-iuran/' . $row->jenis_iuran_id . '/edit') }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ url('jenis-iuran/' . $row->jenis_iuran_id) }}" method="POST" class="d-inline">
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
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
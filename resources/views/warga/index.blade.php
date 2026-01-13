@extends('layouts.dashboard')

@section('content')
    <h2>Data Warga</h2>

    <a href="{{ url('warga/create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Warga Baru
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>ID Warga</th>
                        <th>Nama Warga</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row->warga_id_number }}</td>
                            <td>{{ $row->warga_nama }}</td>
                            <td>{{ $row->warga_alamat }}</td>
                            <td>{{ $row->warga_telepon }}</td>
                            <td>
                                @if($row->warga_status == 'Aktif')
                                    <span class="badge bg-success">{{ $row->warga_status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $row->warga_status }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('warga/' . $row->warga_id . '/edit') }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ url('warga/' . $row->warga_id) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
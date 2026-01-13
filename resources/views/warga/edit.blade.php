@extends('layouts.dashboard')

@section('content')
    <h2>Edit Warga</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('warga/' . $row->warga_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="warga_id_number" class="form-label fw-bold">ID Warga</label>
                    <input type="text" class="form-control @error('warga_id_number') is-invalid @enderror" 
                           name="warga_id_number" id="warga_id_number" 
                           value="{{ old('warga_id_number', $row->warga_id_number) }}" required>
                    @error('warga_id_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="warga_nama" class="form-label fw-bold">Nama Warga</label>
                    <input type="text" class="form-control @error('warga_nama') is-invalid @enderror" 
                           name="warga_nama" id="warga_nama" 
                           value="{{ old('warga_nama', $row->warga_nama) }}" required>
                    @error('warga_nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="warga_alamat" class="form-label fw-bold">Alamat</label>
                    <textarea class="form-control @error('warga_alamat') is-invalid @enderror" 
                              name="warga_alamat" id="warga_alamat" rows="3" required>{{ old('warga_alamat', $row->warga_alamat) }}</textarea>
                    @error('warga_alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="warga_telepon" class="form-label fw-bold">Telepon</label>
                    <input type="text" class="form-control @error('warga_telepon') is-invalid @enderror" 
                           name="warga_telepon" id="warga_telepon" 
                           value="{{ old('warga_telepon', $row->warga_telepon) }}" required>
                    @error('warga_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="warga_status" class="form-label fw-bold">Status</label>
                    <select class="form-control @error('warga_status') is-invalid @enderror" 
                            name="warga_status" id="warga_status" required>
                        <option value="">Pilih Status</option>
                        <option value="Aktif" {{ old('warga_status', $row->warga_status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('warga_status', $row->warga_status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('warga_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ url('warga') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>

        </div>
    </div>
@endsection
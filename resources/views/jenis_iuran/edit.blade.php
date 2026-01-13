@extends('layouts.dashboard')

@section('content')
    <h2>Edit Jenis Iuran</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('jenis-iuran/' . $row->jenis_iuran_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="jenis_iuran_nama" class="form-label fw-bold">Nama Jenis Iuran</label>
                    <input type="text" class="form-control @error('jenis_iuran_nama') is-invalid @enderror" 
                           name="jenis_iuran_nama" id="jenis_iuran_nama" 
                           value="{{ old('jenis_iuran_nama', $row->jenis_iuran_nama) }}" required>
                    @error('jenis_iuran_nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jenis_iuran_nominal" class="form-label fw-bold">Nominal</label>
                    <input type="number" step="0.01" class="form-control @error('jenis_iuran_nominal') is-invalid @enderror" 
                           name="jenis_iuran_nominal" id="jenis_iuran_nominal" 
                           value="{{ old('jenis_iuran_nominal', $row->jenis_iuran_nominal) }}" required>
                    @error('jenis_iuran_nominal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jenis_iuran_deskripsi" class="form-label fw-bold">Deskripsi</label>
                    <textarea class="form-control @error('jenis_iuran_deskripsi') is-invalid @enderror" 
                              name="jenis_iuran_deskripsi" id="jenis_iuran_deskripsi" 
                              rows="3">{{ old('jenis_iuran_deskripsi', $row->jenis_iuran_deskripsi) }}</textarea>
                    @error('jenis_iuran_deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ url('jenis-iuran') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>

        </div>
    </div>
@endsection
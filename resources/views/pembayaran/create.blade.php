@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Pembayaran Baru</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('pembayaran') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="pembayaran_tanggal" class="form-label fw-bold">Tanggal</label>
                    <input type="date" class="form-control @error('pembayaran_tanggal') is-invalid @enderror" 
                           name="pembayaran_tanggal" id="pembayaran_tanggal" 
                           value="{{ old('pembayaran_tanggal', date('Y-m-d')) }}" required>
                    @error('pembayaran_tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="warga_id" class="form-label fw-bold">Nama Warga</label>
                    <select class="form-control @error('warga_id') is-invalid @enderror" 
                            name="warga_id" id="warga_id" required>
                        <option value="">Pilih Warga</option>
                        @foreach($warga as $w)
                            <option value="{{ $w->warga_id }}" {{ old('warga_id') == $w->warga_id ? 'selected' : '' }}>
                                {{ $w->warga_nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('warga_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jenis_iuran_id" class="form-label fw-bold">Jenis Iuran</label>
                    <select class="form-control @error('jenis_iuran_id') is-invalid @enderror" 
                            name="jenis_iuran_id" id="jenis_iuran_id" required>
                        <option value="">Pilih Jenis Iuran</option>
                        @foreach($jenisIuran as $ji)
                            <option value="{{ $ji->jenis_iuran_id }}" 
                                    data-nominal="{{ $ji->jenis_iuran_nominal }}"
                                    {{ old('jenis_iuran_id') == $ji->jenis_iuran_id ? 'selected' : '' }}>
                                {{ $ji->jenis_iuran_nama }} (Rp {{ number_format($ji->jenis_iuran_nominal, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_iuran_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pembayaran_periode" class="form-label fw-bold">Periode</label>
                    <input type="text" class="form-control @error('pembayaran_periode') is-invalid @enderror" 
                           name="pembayaran_periode" id="pembayaran_periode" 
                           value="{{ old('pembayaran_periode') }}" placeholder="Contoh: November 2025" required>
                    @error('pembayaran_periode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pembayaran_nominal" class="form-label fw-bold">Nominal</label>
                    <input type="number" step="0.01" class="form-control @error('pembayaran_nominal') is-invalid @enderror" 
                           name="pembayaran_nominal" id="pembayaran_nominal" 
                           value="{{ old('pembayaran_nominal') }}" required>
                    @error('pembayaran_nominal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pembayaran_status" class="form-label fw-bold">Status</label>
                    <select class="form-control @error('pembayaran_status') is-invalid @enderror" 
                            name="pembayaran_status" id="pembayaran_status" required>
                        <option value="">Pilih Status</option>
                        <option value="Lunas" {{ old('pembayaran_status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ old('pembayaran_status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                    @error('pembayaran_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pembayaran_keterangan" class="form-label fw-bold">Keterangan (Opsional)</label>
                    <textarea class="form-control" name="pembayaran_keterangan" id="pembayaran_keterangan" 
                              rows="3">{{ old('pembayaran_keterangan') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ url('pembayaran') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>

        </div>
    </div>

    <script>
        document.getElementById('jenis_iuran_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const nominal = selectedOption.getAttribute('data-nominal');
            if (nominal) {
                document.getElementById('pembayaran_nominal').value = nominal;
            }
        });
    </script>
@endsection
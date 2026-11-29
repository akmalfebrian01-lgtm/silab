@extends('layouts.app')
@section('title', 'Tambah Data Bahan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-plus-circle text-primary me-2"></i> Tambah Bahan
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route('bahan.index') }}" class="text-decoration-none fw-medium text-muted">BAHAN</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">TAMBAH</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark">Form Tambah Bahan Laboratorium</h5>
        <a href="{{ route('bahan.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('bahan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_bahan" class="form-label fw-bold">Kode Bahan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_bahan') is-invalid @enderror" id="kode_bahan" name="kode_bahan" value="{{ old('kode_bahan') }}" required>
                    @error('kode_bahan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_bahan" class="form-label fw-bold">Nama Bahan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_bahan') is-invalid @enderror" id="nama_bahan" name="nama_bahan" value="{{ old('nama_bahan') }}" required>
                    @error('nama_bahan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="jumlah" class="form-label fw-bold">Stok Saat Ini <span class="text-danger">*</span></label>
                    <input type="number" min="0" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', 10) }}" required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="satuan" class="form-label fw-bold">Satuan (Botol, Gram, dll) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" value="{{ old('satuan', 'Botol') }}" required placeholder="Contoh: Botol, mL, Gram">
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="stok_minimum" class="form-label fw-bold">Batas Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" min="1" class="form-control @error('stok_minimum') is-invalid @enderror" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', 5) }}" required>
                    <small class="text-muted">Peringatan jika di bawah ini</small>
                    @error('stok_minimum')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="tgl_kadaluarsa" class="form-label fw-bold">Tgl Kadaluarsa</label>
                    <input type="date" class="form-control @error('tgl_kadaluarsa') is-invalid @enderror" id="tgl_kadaluarsa" name="tgl_kadaluarsa" value="{{ old('tgl_kadaluarsa') }}">
                    <small class="text-muted">Opsional (untuk zat/reagen)</small>
                    @error('tgl_kadaluarsa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="kondisi" class="form-label fw-bold">Kondisi <span class="text-danger">*</span></label>
                    <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                        <option value="Bagus" {{ old('kondisi', 'Bagus') == 'Bagus' ? 'selected' : '' }}>Bagus (Layak Pakai)</option>
                        <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak / Terkontaminasi</option>
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label fw-bold">Keterangan (Satuan/Volume dll)</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label fw-bold">Foto Bahan (Opsional)</label>
                <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto" accept="image/*">
                <div class="form-text">Format yang didukung: JPG, JPEG, PNG. Maksimal 2MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 shadow-sm rounded-pill">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

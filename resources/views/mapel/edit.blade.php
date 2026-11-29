@extends('layouts.app')
@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-edit text-primary me-2"></i> Edit Mata Pelajaran
        </h2>
        <p class="text-muted mb-0">Ubah data mata pelajaran {{ $mapel->nama_mapel }}.</p>
    </div>
    <a href="{{ route('mapel.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="kode_mapel" class="form-control @error('kode_mapel') is-invalid @enderror" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
                            @error('kode_mapel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori Laboratorium <span class="text-danger">*</span></label>
                            <select name="kategori_lab" class="form-select @error('kategori_lab') is-invalid @enderror" required>
                                <option value="Kimia" {{ old('kategori_lab', $mapel->kategori_lab) == 'Kimia' ? 'selected' : '' }}>🧪 Laboratorium Kimia</option>
                                <option value="Biologi" {{ old('kategori_lab', $mapel->kategori_lab) == 'Biologi' ? 'selected' : '' }}>🧬 Laboratorium Biologi</option>
                                <option value="Fisika" {{ old('kategori_lab', $mapel->kategori_lab) == 'Fisika' ? 'selected' : '' }}>⚛️ Laboratorium Fisika</option>
                                <option value="Komputer" {{ old('kategori_lab', $mapel->kategori_lab) == 'Komputer' ? 'selected' : '' }}>💻 Laboratorium Komputer</option>
                                <option value="Lainnya" {{ old('kategori_lab', $mapel->kategori_lab) == 'Lainnya' ? 'selected' : '' }}>🔬 Laboratorium Lainnya</option>
                            </select>
                            @error('kategori_lab')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="nama_mapel" class="form-control @error('nama_mapel') is-invalid @enderror" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                        @error('nama_mapel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Guru Pengampu Mata Pelajaran</label>
                        <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                            <option value="">-- Pilih Guru Pengampu (Opsional) --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id', $mapel->guru_id) == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} ({{ $guru->no_induk ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi / Silabus Praktikum</label>
                        <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mapel.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Update Mata Pelajaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

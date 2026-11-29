@extends('layouts.app')
@section('title', 'Form Pinjam Alat - Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-plus-circle text-primary me-2"></i> Form Permohonan Pinjam Alat
        </h2>
        <p class="text-muted mb-0">Ajukan kebutuhan alat laboratorium untuk menunjang kegiatan pembelajaran/praktikum.</p>
    </div>
    <a href="{{ route('guru.peminjaman.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('guru.peminjaman.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Alat -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Alat Laboratorium <span class="text-danger">*</span></label>
                        <select name="alat_id" class="form-select @error('alat_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Alat yang Ingin Dipinjam --</option>
                            @foreach($alats as $alat)
                                <option value="{{ $alat->id }}" {{ old('alat_id') == $alat->id ? 'selected' : '' }}>
                                    {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Tersedia: {{ $alat->stok_tersedia }} Unit)
                                </option>
                            @endforeach
                        </select>
                        @error('alat_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah Pinjam & Tanggal -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Jumlah Unit <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_pinjam" class="form-control @error('jumlah_pinjam') is-invalid @enderror" value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                            @error('jumlah_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tgl Mulai Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_pinjam" class="form-control @error('tgl_pinjam') is-invalid @enderror" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                            @error('tgl_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tgl Rencana Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_kembali_rencana" class="form-control @error('tgl_kembali_rencana') is-invalid @enderror" value="{{ old('tgl_kembali_rencana', date('Y-m-d', strtotime('+3 days'))) }}" min="{{ date('Y-m-d') }}" required>
                            @error('tgl_kembali_rencana')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Materi Praktikum / Keperluan Mengajar <span class="text-danger">*</span></label>
                        <textarea name="keperluan" rows="3" class="form-control @error('keperluan') is-invalid @enderror" placeholder="Contoh: Praktikum Fisika rangkaian arus bolak-balik kelas XI..." required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('guru.peminjaman.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i> Informasi Laboran</h6>
            <p class="small text-muted mb-0">Permohonan peminjaman alat dari Guru akan segera ditinjau dan disiapkan oleh tim Laboran SILAB. Anda dapat memantau status persetujuan di tabel riwayat peminjaman.</p>
        </div>
    </div>
</div>
@endsection

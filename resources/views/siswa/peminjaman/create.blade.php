@extends('layouts.app')
@section('title', 'Form Pengajuan Pinjam Alat - Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-plus-circle text-primary me-2"></i> Form Pengajuan Pinjam Alat
        </h2>
        <p class="text-muted mb-0">Isi formulir untuk meminjam alat laboratorium penunjang praktikum Anda.</p>
    </div>
    <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('siswa.peminjaman.store') }}" method="POST">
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
                            <input type="date" name="tgl_kembali_rencana" class="form-control @error('tgl_kembali_rencana') is-invalid @enderror" value="{{ old('tgl_kembali_rencana', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d') }}" required>
                            @error('tgl_kembali_rencana')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Keperluan / Praktikum Mata Pelajaran <span class="text-danger">*</span></label>
                        <textarea name="keperluan" rows="3" class="form-control @error('keperluan') is-invalid @enderror" placeholder="Contoh: Praktikum Kimia larutan asam basa kelas XII IPA..." required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-paper-plane me-1"></i> Ajukan Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-shield-alt text-primary me-2"></i> Tata Tertib Lab</h6>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2">Permohonan akan ditinjau oleh Laboran/Admin Lab sebelum diserahkan.</li>
                <li class="mb-2">Siswa bertanggung jawab penuh atas keutuhan alat yang dipinjam.</li>
                <li class="mb-2">Kembalikan alat tepat waktu dan dalam kondisi bersih serta rapi.</li>
                <li>Jika terjadi kerusakan atau kehilangan, siswa wajib melapor ke Laboran.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

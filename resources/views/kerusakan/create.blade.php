@extends('layouts.app')
@section('title', 'Form Lapor Kerusakan Alat')

@section('content')
@php
    $currentRole = 'admin';
    if (Auth::guard('guru')->check()) {
        $currentRole = 'guru';
    } elseif (Auth::guard('siswa')->check()) {
        $currentRole = 'siswa';
    }

    $indexRoute = match($currentRole) {
        'guru' => 'guru.kerusakan.index',
        'siswa' => 'siswa.kerusakan.index',
        default => 'kerusakan.index',
    };

    $storeRoute = match($currentRole) {
        'guru' => 'guru.kerusakan.store',
        'siswa' => 'siswa.kerusakan.store',
        default => 'kerusakan.store',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-exclamation-triangle text-danger me-2"></i> Form Pelaporan Kerusakan Alat
        </h2>
        <p class="text-muted mb-0">Laporkan alat laboratorium yang rusak, retak/pecah, atau tidak berfungsi agar segera ditindaklanjuti.</p>
    </div>
    <a href="{{ route($indexRoute) }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route($storeRoute) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Pilih Alat -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Alat Laboratorium <span class="text-danger">*</span></label>
                        <select name="alat_id" class="form-select @error('alat_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Alat yang Mengalami Masalah --</option>
                            @foreach($alats as $alat)
                                <option value="{{ $alat->id }}" {{ old('alat_id') == $alat->id ? 'selected' : '' }}>
                                    {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Kondisi saat ini: {{ $alat->kondisi }})
                                </option>
                            @endforeach
                        </select>
                        @error('alat_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Lokasi Lab & Tingkat Urgensi -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lokasi / Meja Lab</label>
                            <input type="text" name="lokasi_lab" class="form-control @error('lokasi_lab') is-invalid @enderror" value="{{ old('lokasi_lab') }}" placeholder="Contoh: Meja Praktikum 3 / Lemari Kimia A">
                            @error('lokasi_lab')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tingkat Urgensi <span class="text-danger">*</span></label>
                            <select name="tingkat_urgensi" class="form-select @error('tingkat_urgensi') is-invalid @enderror" required>
                                <option value="Sedang" {{ old('tingkat_urgensi') == 'Sedang' ? 'selected' : '' }}>Sedang (Perlu dicek sebelum praktikum berikutnya)</option>
                                <option value="Tinggi" {{ old('tingkat_urgensi') == 'Tinggi' ? 'selected' : '' }}>Tinggi (Mendesak / Berbahaya / Korsleting)</option>
                                <option value="Rendah" {{ old('tingkat_urgensi') == 'Rendah' ? 'selected' : '' }}>Rendah (Kerusakan minor fisik)</option>
                            </select>
                            @error('tingkat_urgensi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi Kerusakan -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kronologi / Rincian Kerusakan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_kerusakan" rows="4" class="form-control @error('deskripsi_kerusakan') is-invalid @enderror" placeholder="Jelaskan secara detail bagian yang rusak, penyebab (jika tahu), atau indikasi malfungsi..." required>{{ old('deskripsi_kerusakan') }}</textarea>
                        @error('deskripsi_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Foto Bukti -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Unggah Foto Bukti Kerusakan (Opsional)</label>
                        <input type="file" name="foto_bukti" class="form-control @error('foto_bukti') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                        @error('foto_bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route($indexRoute) }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-shield-alt text-danger me-2"></i> Prosedur K3 Lab</h6>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2">Jika alat berupa kaca pecah atau zat berbahaya tumpah, hindari menyentuh langsung dengan tangan terbuka.</li>
                <li class="mb-2">Segera beri penanda / isolasi area agar tidak membahayakan peserta praktikum lain.</li>
                <li>Petugas laboran akan segera memverifikasi dan menjadwalkan perbaikan / penggantian unit.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

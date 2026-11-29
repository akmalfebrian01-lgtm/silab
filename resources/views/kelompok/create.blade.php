@extends('layouts.app')
@section('title', 'Buat Kelompok Praktikum')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-plus-circle text-primary me-2"></i> Buat Kelompok Meja Lab
        </h2>
        <p class="text-muted mb-0">Bagi siswa ke dalam kelompok meja praktikum dan tentukan ketua kelompok.</p>
    </div>
    <a href="{{ route($rolePrefix . 'kelompok.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route($rolePrefix . 'kelompok.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kelompok / Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelompok" class="form-control @error('nama_kelompok') is-invalid @enderror" value="{{ old('nama_kelompok') }}" placeholder="Contoh: Kelompok Meja 1 (Fisika)" required>
                        @error('nama_kelompok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelases as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }} ({{ $kelas->jurusan }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Sesi Jadwal Praktikum</label>
                            <select name="jadwal_praktikum_id" class="form-select">
                                <option value="">-- Umum / Semua Sesi --</option>
                                @foreach($jadwals as $jadwal)
                                    <option value="{{ $jadwal->id }}" {{ old('jadwal_praktikum_id') == $jadwal->id ? 'selected' : '' }}>
                                        {{ $jadwal->judul }} ({{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ketua / PIC Meja Praktikum</label>
                        <select name="ketua_siswa_id" class="form-select">
                            <option value="">-- Pilih Ketua Kelompok (Opsional) --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('ketua_siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama }} ({{ $siswa->kelas ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Anggota Siswa (Multi-select)</label>
                        <select name="siswa_ids[]" class="form-select" multiple style="height: 180px;">
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nis ?? '-' }} - {{ $siswa->nama }} ({{ $siswa->kelas ?? '-' }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tahan tombol Ctrl (Windows) untuk memilih beberapa siswa sekaligus.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan / Catatan Meja Lab</label>
                        <textarea name="keterangan" rows="2" class="form-control" placeholder="Contoh: Meja Lab sebelah barat, bertanggung jawab atas Mikroskop No. 3...">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route($rolePrefix . 'kelompok.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Kelompok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Jadwal Praktikum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-plus-circle text-primary me-2"></i> TAMBAH JADWAL
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.dashboard' : 'dashboard') }}" class="text-decoration-none fw-medium text-primary">HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.jadwal.index' : 'jadwal.index') }}" class="text-decoration-none fw-medium text-primary">JADWAL</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">TAMBAH</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="{{ route(auth('guru')->check() ? 'guru.jadwal.store' : 'jadwal.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-bold text-secondary">Judul Praktikum <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-primary"></i></span>
                        <input type="text" name="judul" class="form-control border-start-0 bg-light @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required placeholder="Masukkan judul praktikum">
                    </div>
                    @error('judul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-bold text-secondary">Laboratorium yang Dipakai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-flask text-primary"></i></span>
                        <select name="lokasi" class="form-select border-start-0 bg-light @error('lokasi') is-invalid @enderror" required>
                            <option value="" disabled {{ old('lokasi') ? '' : 'selected' }}>-- Pilih Laboratorium --</option>
                            @foreach($labOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('lokasi') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('lokasi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Tanggal <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar-alt text-primary"></i></span>
                        <input type="date" name="tanggal" class="form-control border-start-0 bg-light @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}" required>
                    </div>
                    @error('tanggal') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Waktu Mulai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-clock text-primary"></i></span>
                        <input type="time" name="waktu_mulai" class="form-control border-start-0 bg-light @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai') }}" required>
                    </div>
                    @error('waktu_mulai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Waktu Selesai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-clock text-primary"></i></span>
                        <input type="time" name="waktu_selesai" class="form-control border-start-0 bg-light @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai') }}" required>
                    </div>
                    @error('waktu_selesai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Tambahkan deskripsi atau instruksi tambahan (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route(auth('guru')->check() ? 'guru.jadwal.index' : 'jadwal.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-save me-1"></i> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection

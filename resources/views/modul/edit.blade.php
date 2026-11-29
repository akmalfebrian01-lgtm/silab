@extends('layouts.app')
@section('title', 'Edit Modul Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-edit text-warning me-2"></i> EDIT MODUL
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.dashboard' : 'dashboard') }}" class="text-decoration-none fw-medium text-info">HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.modul.index' : 'modul.index') }}" class="text-decoration-none fw-medium text-info">MODUL</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">EDIT</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="{{ route(auth('guru')->check() ? 'guru.modul.update' : 'modul.update', $modul->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Judul Modul <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-info"></i></span>
                    <input type="text" name="judul" class="form-control border-start-0 bg-light @error('judul') is-invalid @enderror" value="{{ old('judul', $modul->judul) }}" required>
                </div>
                @error('judul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">File Modul (Opsional)</label>
                <input type="file" name="file_modul" class="form-control bg-light @error('file_modul') is-invalid @enderror" accept=".pdf,.doc,.docx,.ppt,.pptx">
                <div class="form-text">Biarkan kosong jika tidak ingin mengubah file. Saat ini: <a href="{{ Storage::url($modul->file_path) }}" target="_blank">Lihat File Lama</a></div>
                @error('file_modul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $modul->deskripsi) }}</textarea>
                @error('deskripsi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route(auth('guru')->check() ? 'guru.modul.index' : 'modul.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">Batal</a>
                <button type="submit" class="btn btn-warning rounded-pill px-4 shadow-sm text-white"><i class="fas fa-save me-1"></i> Update Modul</button>
            </div>
        </form>
    </div>
</div>
@endsection

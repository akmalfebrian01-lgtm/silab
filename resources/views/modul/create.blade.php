@extends('layouts.app')
@section('title', 'Upload Modul Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-upload text-info me-2"></i> UPLOAD MODUL
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.dashboard' : 'dashboard') }}" class="text-decoration-none fw-medium text-info">HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.modul.index' : 'modul.index') }}" class="text-decoration-none fw-medium text-info">MODUL</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">UPLOAD</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="{{ route(auth('guru')->check() ? 'guru.modul.store' : 'modul.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Judul Modul <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-info"></i></span>
                    <input type="text" name="judul" class="form-control border-start-0 bg-light @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required placeholder="Masukkan judul modul">
                </div>
                @error('judul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">File Modul (PDF, DOC, PPT) <span class="text-danger">*</span></label>
                <input type="file" name="file_modul" class="form-control bg-light @error('file_modul') is-invalid @enderror" required accept=".pdf,.doc,.docx,.ppt,.pptx">
                <div class="form-text">Maksimal ukuran file: 10MB.</div>
                @error('file_modul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Tambahkan deskripsi mengenai modul ini (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route(auth('guru')->check() ? 'guru.modul.index' : 'modul.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">Batal</a>
                <button type="submit" class="btn btn-info rounded-pill px-4 shadow-sm text-white"><i class="fas fa-upload me-1"></i> Upload Modul</button>
            </div>
        </form>
    </div>
</div>
@endsection

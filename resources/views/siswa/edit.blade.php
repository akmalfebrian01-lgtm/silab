@extends('layouts.app')
@section('title', 'Edit Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-user-graduate text-primary me-2"></i> Edit Data Siswa
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route('siswa.index') }}" class="text-decoration-none fw-medium text-muted">SISWA</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">EDIT</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex align-items-center" style="border-radius: 12px 12px 0 0;">
        <a href="{{ route('siswa.index') }}" class="btn btn-light btn-sm me-3 rounded-circle shadow-sm" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-arrow-left text-secondary"></i>
        </a>
        <h5 class="mb-0 fw-bold text-dark">Form Edit Siswa</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('siswa.form')
            
            <hr class="my-4 text-muted">
            <div class="d-flex justify-content-end">
                <a href="{{ route('siswa.index') }}" class="btn btn-light text-muted px-4 me-2 fw-medium shadow-sm">Batal</a>
                <button type="submit" class="btn btn-primary-custom px-4 fw-medium shadow-sm">
                    <i class="fas fa-save me-1"></i> Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

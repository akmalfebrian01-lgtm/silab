@extends('layouts.app')
@section('title', 'Tambah Data Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-user-plus text-primary me-2"></i> Tambah Data Guru
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none fw-medium text-muted">USERS</a></li>
            <li class="breadcrumb-item"><a href="{{ route('guru.index') }}" class="text-decoration-none fw-medium text-primary">GURU</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">TAMBAH</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-edit me-2"></i> Form Tambah Guru</h5>
    </div>
    <div class="card-body p-4 border-top">
        <form action="{{ route('guru.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('guru.form')
        </form>
    </div>
</div>
@endsection

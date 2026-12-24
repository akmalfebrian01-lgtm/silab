@extends('layouts.app')
@section('title', 'Modul Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-book text-info me-2"></i> KELOLA MODUL PEMBELAJARAN
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route(auth('guru')->check() ? 'guru.dashboard' : 'dashboard') }}" class="text-decoration-none fw-medium text-info"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">MODUL</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-file-pdf text-info me-2"></i> Daftar Modul Pembelajaran</h5>
        <a href="{{ route(auth('guru')->check() ? 'guru.modul.create' : 'modul.create') }}" class="btn btn-info btn-sm rounded-pill px-3 shadow-sm text-white">
            <i class="fas fa-upload me-1"></i> Upload Modul
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 10px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="rounded-start">No</th>
                        <th>Judul Modul</th>
                        <th>Deskripsi</th>
                        <th>File</th>
                        <th>Tgl Upload</th>
                        <th class="rounded-end text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($moduls as $modul)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-medium">{{ $modul->judul }}</td>
                        <td>{{ Str::limit($modul->deskripsi, 50) }}</td>
                        <td>
                            <a href="{{ Storage::url($modul->file_path) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">
                                <i class="fas fa-download me-1"></i> Lihat File
                            </a>
                        </td>
                        <td>{{ $modul->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route(auth('guru')->check() ? 'guru.modul.edit' : 'modul.edit', $modul->id) }}" class="btn btn-warning btn-sm rounded-pill shadow-sm px-3 text-white">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route(auth('guru')->check() ? 'guru.modul.destroy' : 'modul.destroy', $modul->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus modul ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill shadow-sm px-3">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3 text-light"></i>
                            <p class="mb-0">Belum ada data modul pembelajaran.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

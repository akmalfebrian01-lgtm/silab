@extends('layouts.app')
@section('title', 'Jadwal Praktikum')

@section('content')
@php $bolehKelola = request()->routeIs('jadwal.*'); @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-calendar-alt text-primary me-2"></i> {{ $bolehKelola ? 'KELOLA JADWAL PRAKTIKUM' : 'JADWAL PRAKTIKUM' }}
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route($bolehKelola ? 'dashboard' : 'guru.dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">JADWAL</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i> Daftar Jadwal Praktikum</h5>
        <div class="d-flex gap-2">
            @if(auth()->check() && (auth()->user()->role ?? '') === 'admin')
            <a href="{{ route('rekap.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm d-flex align-items-center gap-1">
                <i class="fas fa-file-excel"></i> Rekap Pemakaian Lab
            </a>
            @endif
            @if($bolehKelola)
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Jadwal
            </a>
            @endif
        </div>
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
                        <th>Judul Praktikum</th>
                        <th>Laboratorium</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Deskripsi</th>
                        @if($bolehKelola)
                        <th class="rounded-end text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-medium">
                            {{ $jadwal->judul }}
                            @if($jadwal->guru)
                                <div class="small text-muted fw-normal"><i class="fas fa-chalkboard-teacher me-1"></i>{{ $jadwal->guru->nama }}</div>
                            @endif
                            @if($jadwal->kelas)
                                <div class="small text-muted fw-normal"><i class="fas fa-door-open me-1"></i>Kelas {{ $jadwal->kelas->nama_kelas }}</div>
                            @endif
                        </td>
                        <td>{!! $jadwal->lokasi_badge !!}</td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}</td>
                        <td>{{ Str::limit($jadwal->deskripsi, 50) }}</td>
                        @if($bolehKelola)
                        <td class="text-center">
                            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm rounded-pill shadow-sm px-3 text-white">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill shadow-sm px-3">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $bolehKelola ? 7 : 6 }}" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                            <p class="mb-0">Belum ada data jadwal praktikum.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

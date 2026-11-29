@extends('layouts.app')
@section('title', 'Detail Kelompok Praktikum')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-users text-primary me-2"></i> {{ $kelompok->nama_kelompok }}
        </h2>
        <p class="text-muted mb-0">Kelas: <span class="fw-bold text-dark">{{ $kelompok->kelas->nama_kelas ?? '-' }}</span> | Sesi: <span class="fw-bold text-dark">{{ $kelompok->jadwal->judul ?? 'Umum' }}</span></p>
    </div>
    <a href="{{ route($rolePrefix . 'kelompok.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-user-friends text-primary me-2"></i> Daftar Anggota Siswa ({{ $kelompok->anggotas->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" width="8%">#</th>
                                <th>NIS / NISN</th>
                                <th>Nama Lengkap</th>
                                <th>Gender</th>
                                <th>Status di Kelompok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelompok->anggotas as $index => $siswa)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td class="fw-medium">{{ $siswa->nis ?? $siswa->nisn ?? '-' }}</td>
                                <td class="fw-bold text-dark">{{ $siswa->nama }}</td>
                                <td>{{ $siswa->gender ?? 'Laki-laki' }}</td>
                                <td>
                                    @if($kelompok->ketua_siswa_id == $siswa->id)
                                        <span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i> Ketua / PIC</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Anggota</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada anggota siswa di kelompok ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-info-circle text-primary me-2"></i> Informasi Kelompok</h6>
            </div>
            <div class="card-body">
                <p class="mb-1 text-muted small">Ketua / PIC Meja</p>
                <p class="fw-bold text-dark mb-3">
                    @if($kelompok->ketua)
                        <i class="fas fa-user-check text-success me-1"></i> {{ $kelompok->ketua->nama }}
                    @else
                        <span class="text-muted">Belum Ditentukan</span>
                    @endif
                </p>

                <p class="mb-1 text-muted small">Catatan / Tugas Meja</p>
                <p class="text-dark bg-light p-3 rounded-3 mb-0">{{ $kelompok->keterangan ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

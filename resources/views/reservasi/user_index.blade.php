@extends('layouts.app')
@section('title', 'Booking Lab Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-calendar-plus text-primary me-2"></i> BOOKING / RESERVASI LAB
        </h2>
        <p class="text-muted mb-0 small">Ajukan pemakaian laboratorium di luar jadwal rutin dan pantau persetujuan Admin.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">BOOKING LAB</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i> Riwayat Pengajuan Booking Saya</h5>
        <a href="{{ route($routePrefix . '.reservasi.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> Ajukan Booking Lab
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Laboratorium</th>
                        <th>Kegiatan / Judul</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold font-monospace text-primary">{{ $item->kode_reservasi }}</td>
                        <td>{!! $item->lokasi_badge !!}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->judul }}</div>
                            @if($item->keperluan)
                                <small class="text-muted">{{ Str::limit($item->keperluan, 50) }}</small>
                            @endif
                            @foreach($item->peminjamanAlats as $pinjam)
                                <div class="small mt-1"><i class="fas fa-toolbox text-secondary me-1"></i>{{ $pinjam->alat->nama_alat ?? '-' }} ({{ $pinjam->jumlah_pinjam }}) {!! $pinjam->status_badge !!}</div>
                            @endforeach
                        </td>
                        <td class="text-nowrap">
                            <div>{{ $item->tanggal->translatedFormat('d F Y') }}</div>
                            <span class="badge bg-light text-dark border font-monospace">
                                {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                            </span>
                        </td>
                        <td>{!! $item->status_badge !!}</td>
                        <td class="small text-muted">{{ $item->catatan_admin ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 text-light"></i>
                            <p class="mb-2">Anda belum memiliki pengajuan booking laboratorium.</p>
                            <a href="{{ route($routePrefix . '.reservasi.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                <i class="fas fa-plus me-1"></i> Buat Pengajuan Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

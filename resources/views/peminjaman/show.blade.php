@extends('layouts.app')
@section('title', 'Detail Peminjaman Alat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-file-invoice text-primary me-2"></i> Detail Peminjaman Alat
        </h2>
        <p class="text-muted mb-0">Kode Transaksi: <span class="fw-bold text-dark">{{ $peminjaman->kode_peminjaman }}</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak Bukti
        </button>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <div>
                        <span class="text-muted small">Status Peminjaman</span>
                        <div class="mt-1">{!! $peminjaman->status_badge !!}</div>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small">Waktu Transaksi</span>
                        <div class="fw-medium text-dark">{{ $peminjaman->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-toolbox text-primary me-2"></i> Rincian Barang yang Dipinjam</h6>
                <div class="table-responsive">
                <table class="table table-bordered align-middle mb-4">
                    <thead class="bg-light">
                        <tr>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kondisi Pinjam</th>
                            <th class="text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">{{ $peminjaman->alat->kode_alat ?? '-' }}</td>
                            <td>{{ $peminjaman->alat->nama_alat ?? 'Alat Tidak Ditemukan' }}</td>
                            <td><span class="badge bg-success bg-opacity-75">{{ $peminjaman->kondisi_pinjam }}</span></td>
                            <td class="text-center fw-bold">{{ $peminjaman->jumlah_pinjam }} Unit</td>
                        </tr>
                    </tbody>
                </table>
                </div>

                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-calendar-alt text-primary me-2"></i> Jadwal Peminjaman & Pengembalian</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block">Tanggal Mulai Pinjam</span>
                            <strong class="text-dark">{{ $peminjaman->tgl_pinjam->translatedFormat('d F Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block">Batas Rencana Kembali</span>
                            <strong class="text-dark">{{ $peminjaman->tgl_kembali_rencana->translatedFormat('d F Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block">Tanggal Pengembalian Aktual</span>
                            <strong class="{{ $peminjaman->tgl_kembali_aktual ? 'text-success' : 'text-muted' }}">
                                {{ $peminjaman->tgl_kembali_aktual ? $peminjaman->tgl_kembali_aktual->translatedFormat('d M Y, H:i') : 'Belum Dikembalikan' }}
                            </strong>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-info-circle text-primary me-2"></i> Keperluan Peminjaman</h6>
                <p class="p-3 bg-light rounded-3 mb-4 text-dark">{{ $peminjaman->keperluan }}</p>

                @if($peminjaman->catatan_admin)
                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-comment-dots text-primary me-2"></i> Catatan Laboran / Admin</h6>
                <p class="p-3 bg-warning bg-opacity-10 text-dark rounded-3 mb-4 border border-warning">{{ $peminjaman->catatan_admin }}</p>
                @endif

                @if($peminjaman->status === 'dikembalikan')
                <div class="alert alert-success d-flex align-items-center mb-0">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="alert-heading mb-1 fw-bold">Alat Telah Dikembalikan</h6>
                        <small>Kondisi saat kembali: <strong>{{ $peminjaman->kondisi_kembali }}</strong> | Denda: <strong>Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</strong></small>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Info Peminjam -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-user text-primary me-2"></i> Informasi Peminjam</h6>
            </div>
            <div class="card-body">
                <p class="mb-1 text-muted small">Tipe Peminjam</p>
                <p class="fw-bold text-dark mb-3"><span class="badge bg-primary">{{ strtoupper($peminjaman->peminjam_type) }}</span></p>

                <p class="mb-1 text-muted small">Nama Peminjam</p>
                <p class="fw-bold text-dark mb-3">{{ $peminjaman->nama_peminjam }}</p>

                @if($peminjaman->peminjam_type === 'siswa' && $peminjaman->siswa)
                    <p class="mb-1 text-muted small">NIS / NISN</p>
                    <p class="fw-medium text-dark mb-3">{{ $peminjaman->siswa->nis ?? $peminjaman->siswa->nisn ?? '-' }}</p>
                    <p class="mb-1 text-muted small">Kelas</p>
                    <p class="fw-medium text-dark mb-0">{{ $peminjaman->siswa->kelas ?? '-' }}</p>
                @elseif($peminjaman->peminjam_type === 'guru' && $peminjaman->guru)
                    <p class="mb-1 text-muted small">No Induk Guru</p>
                    <p class="fw-medium text-dark mb-3">{{ $peminjaman->guru->no_induk ?? '-' }}</p>
                    <p class="mb-1 text-muted small">Telepon</p>
                    <p class="fw-medium text-dark mb-0">{{ $peminjaman->guru->telepon ?? '-' }}</p>
                @endif
            </div>
        </div>

        <!-- Petugas Lab / Approver -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-user-shield text-primary me-2"></i> Petugas Laboratorium</h6>
            </div>
            <div class="card-body">
                <p class="mb-1 text-muted small">Petugas Pemroses</p>
                <p class="fw-bold text-dark mb-0">{{ $peminjaman->approver->name ?? 'Admin Laboran' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

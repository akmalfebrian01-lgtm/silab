@extends('layouts.app')
@section('title', 'Peminjaman Alat Saya - Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-hand-holding text-primary me-2"></i> Peminjaman Alat Laboratorium
        </h2>
        <p class="text-muted mb-0">Ajukan permohonan alat untuk keperluan mengajar & praktikum kelas.</p>
    </div>
    <a href="{{ route('guru.peminjaman.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
        <i class="fas fa-plus-circle me-1"></i> Ajukan Pinjam Alat
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2"></i> Riwayat Pengajuan & Peminjaman Saya</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode Peminjaman</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th>Catatan Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamans as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->alat->nama_alat ?? 'Alat Dihapus' }}</td>
                        <td>{{ $item->jumlah_pinjam }} Unit</td>
                        <td>{{ $item->tgl_pinjam->translatedFormat('d M Y') }}</td>
                        <td>{{ $item->tgl_kembali_rencana->translatedFormat('d M Y') }}</td>
                        <td>{!! $item->status_badge !!}</td>
                        <td>
                            @if($item->catatan_admin)
                                <small class="text-muted">{{ $item->catatan_admin }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Kelola Reservasi Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-calendar-check text-primary me-2"></i> RESERVASI &amp; BOOKING LAB
        </h2>
        <p class="text-muted mb-0 small">Tinjau dan setujui pengajuan pemakaian ruang laboratorium dari Guru &amp; Siswa.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">RESERVASI LAB</li>
        </ol>
    </nav>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md col-6">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
            <span class="text-muted small fw-semibold">TOTAL PENGAJUAN</span>
            <h3 class="fw-bold text-primary mb-0 mt-1">{{ $stats['total'] }}</h3>
        </div>
    </div>
    <div class="col-md col-6">
        <div class="card border-0 shadow-sm p-3 h-100 border-start border-4 border-warning" style="border-radius: 12px;">
            <span class="text-muted small fw-semibold">MENUNGGU TINJAUAN</span>
            <h3 class="fw-bold text-warning mb-0 mt-1">{{ $stats['menunggu'] }}</h3>
        </div>
    </div>
    <div class="col-md col-6">
        <div class="card border-0 shadow-sm p-3 h-100 border-start border-4 border-success" style="border-radius: 12px;">
            <span class="text-muted small fw-semibold">DISETUJUI</span>
            <h3 class="fw-bold text-success mb-0 mt-1">{{ $stats['disetujui'] }}</h3>
        </div>
    </div>
    <div class="col-md col-6">
        <div class="card border-0 shadow-sm p-3 h-100 border-start border-4 border-danger" style="border-radius: 12px;">
            <span class="text-muted small fw-semibold">DITOLAK</span>
            <h3 class="fw-bold text-danger mb-0 mt-1">{{ $stats['ditolak'] }}</h3>
        </div>
    </div>
    <div class="col-md col-6">
        <div class="card border-0 shadow-sm p-3 h-100 border-start border-4 border-secondary" style="border-radius: 12px;">
            <span class="text-muted small fw-semibold">DIBATALKAN</span>
            <h3 class="fw-bold text-secondary mb-0 mt-1">{{ $stats['dibatalkan'] }}</h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-white border-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i> Daftar Permohonan Booking Lab</h5>
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('reservasi.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
            <a href="{{ route('reservasi.index', ['status' => 'menunggu']) }}" class="btn {{ request('status') == 'menunggu' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">Menunggu</a>
            <a href="{{ route('reservasi.index', ['status' => 'disetujui']) }}" class="btn {{ request('status') == 'disetujui' ? 'btn-success' : 'btn-outline-success' }}">Disetujui</a>
            <a href="{{ route('reservasi.index', ['status' => 'ditolak']) }}" class="btn {{ request('status') == 'ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">Ditolak</a>
            <a href="{{ route('reservasi.index', ['status' => 'dibatalkan']) }}" class="btn {{ request('status') == 'dibatalkan' ? 'btn-secondary' : 'btn-outline-secondary' }}">Dibatalkan</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable w-100" data-order="[]">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pemohon</th>
                        <th>Laboratorium &amp; Kegiatan</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Cek Bentrok</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $item)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $item->kode_reservasi }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_pemohon }}</div>
                            <span class="badge bg-light text-dark border">{{ ucfirst($item->pemohon_type) }}</span>
                        </td>
                        <td>
                            <div class="mb-1">{!! $item->lokasi_badge !!}</div>
                            <div class="fw-semibold text-dark">{{ $item->judul }}</div>
                            @if($item->keperluan)
                                <small class="text-muted">{{ Str::limit($item->keperluan, 55) }}</small>
                            @endif
                            @foreach($item->peminjamanAlats as $pinjam)
                                <div class="small {{ $pinjam->status === 'ditolak' ? 'text-muted text-decoration-line-through' : 'text-dark' }}">
                                    <i class="fas fa-toolbox text-secondary me-1"></i>{{ $pinjam->alat->nama_alat ?? '-' }} ({{ $pinjam->jumlah_pinjam }})
                                    @if(isset($item->alat_kurang[$pinjam->id]))
                                        <span class="text-danger fw-semibold">&mdash; stok kurang, sisa {{ $item->alat_kurang[$pinjam->id] }}</span>
                                    @elseif($pinjam->status === 'menunggu')
                                        <span class="text-success">&mdash; stok cukup</span>
                                    @endif
                                </div>
                            @endforeach
                            @if($item->alat_kurang)
                                <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}" class="small">Tolak alat yang kurang di Peminjaman Alat</a>
                            @elseif($item->peminjamanAlats->contains('status', 'disetujui'))
                                <a href="{{ route('peminjaman.index', ['status' => 'disetujui']) }}" class="small">Serahkan alat</a>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <div class="fw-medium">{{ $item->tanggal->translatedFormat('d F Y') }}</div>
                            <span class="badge bg-light text-dark border font-monospace">
                                {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            @if($item->status === 'menunggu')
                                @if($item->sudahLewat())
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        <i class="fas fa-history me-1"></i> Waktu Sudah Lewat
                                    </span>
                                @elseif($item->conflict_info)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Bentrok ({{ $item->conflict_info['waktu_mulai'] }}-{{ $item->conflict_info['waktu_selesai'] }})
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fas fa-check-circle me-1"></i> Jadwal Kosong
                                    </span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>{!! $item->status_badge !!}</td>
                        <td class="text-center">
                            @if($item->status === 'menunggu')
                                <form action="{{ route('reservasi.approve', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui booking ini dan masukkan otomatis ke Data Jadwal?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 my-1 shadow-sm text-nowrap" {{ $item->sudahLewat() || $item->conflict_info || $item->alat_kurang ? 'disabled' : '' }}>
                                        <i class="fas fa-check me-1"></i> Setujui
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3 my-1 shadow-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $item->id }}">
                                    <i class="fas fa-times me-1"></i> Tolak
                                </button>

                                <!-- Reject Reason Modal -->
                                <div class="modal fade text-start" id="rejectModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                                            <form action="{{ route('reservasi.reject', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header border-0 pb-0">
                                                    <h6 class="modal-title fw-bold">Tolak Pengajuan {{ $item->kode_reservasi }}</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label class="form-label small fw-semibold text-secondary">Alasan / Catatan Admin (Opsional)</label>
                                                    <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Contoh: Ruang lab sedang dipakai pemeliharaan alat."></textarea>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger rounded-pill px-3">Konfirmasi Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <small class="text-muted d-block">{{ Str::limit($item->catatan_admin, 35) }}</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-check fa-3x mb-3 text-light"></i>
                            <p class="mb-0">Belum ada pengajuan booking laboratorium.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Transaksi Peminjaman Alat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-hand-holding text-primary me-2"></i> Peminjaman Alat Laboratorium
        </h2>
        <p class="text-muted mb-0">Kelola permohonan pinjam, persetujuan, dan pengembalian inventaris lab.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Catat Peminjaman
        </a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-clipboard-list fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Peminjaman</span>
                    <h4 class="mb-0 fw-bold">{{ $stats['total'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning me-3">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Menunggu Persetujuan</span>
                    <h4 class="mb-0 fw-bold text-warning">{{ $stats['menunggu'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-people-carry fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Sedang Dipinjam</span>
                    <h4 class="mb-0 fw-bold text-info">{{ $stats['dipinjam'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-check-double fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Selesai / Kembali</span>
                    <h4 class="mb-0 fw-bold text-success">{{ $stats['dikembalikan'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i> Daftar Transaksi Peminjaman</h5>
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('peminjaman.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
            <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}" class="btn {{ request('status') == 'menunggu' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">Menunggu</a>
            <a href="{{ route('peminjaman.index', ['status' => 'disetujui']) }}" class="btn {{ request('status') == 'disetujui' ? 'btn-primary' : 'btn-outline-secondary' }}">Siap Diserahkan</a>
            <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}" class="btn {{ request('status') == 'dipinjam' ? 'btn-info text-dark' : 'btn-outline-secondary' }}">Dipinjam</a>
            <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="btn {{ request('status') == 'terlambat' ? 'btn-danger' : 'btn-outline-secondary' }}">Terlambat</a>
            <a href="{{ route('peminjaman.index', ['status' => 'dikembalikan']) }}" class="btn {{ request('status') == 'dikembalikan' ? 'btn-success' : 'btn-outline-secondary' }}">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Alat & Jml</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamans as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <a href="{{ route('peminjaman.show', $item->id) }}" class="fw-bold text-decoration-none text-primary">
                                {{ $item->kode_peminjaman }}
                            </a>
                        </td>
                        <td>
                            <div>
                                <span class="fw-semibold">{{ $item->nama_peminjam }}</span>
                                <br>
                                <span class="badge bg-light text-secondary border small">{{ strtoupper($item->peminjam_type) }}</span>
                                @if($item->reservasiLab)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle small"><i class="fas fa-calendar-check me-1"></i>{{ $item->reservasiLab->kode_reservasi }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="fw-medium text-dark">{{ $item->alat ? $item->alat->nama_alat : 'Alat Dihapus' }}</span>
                            <br>
                            <small class="text-muted">{{ $item->jumlah_pinjam }} Unit</small>
                        </td>
                        <td>{{ $item->tgl_pinjam->translatedFormat('d M Y') }}</td>
                        <td>
                            <span class="{{ $item->status === 'terlambat' ? 'text-danger fw-bold' : '' }}">
                                {{ $item->tgl_kembali_rencana->translatedFormat('d M Y') }}
                            </span>
                        </td>
                        <td>{!! $item->status_badge !!}</td>
                        <td class="text-center">
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-light btn-sm border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Pilih Aksi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('peminjaman.show', $item->id) }}">
                                            <i class="fas fa-eye text-primary me-2"></i> Detail
                                        </a>
                                    </li>

                                    @if($item->status === 'menunggu' && $item->reservasi_lab_id)
                                    <li>
                                        <a class="dropdown-item text-success" href="{{ route('reservasi.index', ['status' => 'menunggu']) }}">
                                            <i class="fas fa-calendar-check me-2"></i> Tinjau di Pengajuan Booking
                                        </a>
                                    </li>
                                    @elseif($item->status === 'disetujui')
                                    <li>
                                        <form action="{{ route('peminjaman.serahkan', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success" onclick="return confirm('Serahkan alat ini sekarang? Stok akan berkurang.')">
                                                <i class="fas fa-hand-holding me-2"></i> Serahkan Alat
                                            </button>
                                        </form>
                                    </li>
                                    @elseif($item->status === 'menunggu')
                                    <li>
                                        <form action="{{ route('peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success" onclick="return confirm('Setujui peminjaman ini dan serahkan alat?')">
                                                <i class="fas fa-check-circle me-2"></i> Setujui (Serahkan Alat)
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                    @if(in_array($item->status, ['menunggu', 'disetujui']))
                                    <li>
                                        <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#modalReject{{ $item->id }}">
                                            <i class="fas fa-times-circle me-2"></i> Tolak Permohonan
                                        </button>
                                    </li>
                                    @endif

                                    @if(in_array($item->status, ['dipinjam', 'terlambat']))
                                    <li>
                                        <button type="button" class="dropdown-item text-success fw-medium" data-bs-toggle="modal" data-bs-target="#modalKembali{{ $item->id }}">
                                            <i class="fas fa-undo-alt me-2"></i> Proses Pengembalian
                                        </button>
                                    </li>
                                    @endif

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" class="dropdown-item text-danger" onclick="confirmDelete('{{ $item->id }}')">
                                            <i class="fas fa-trash-alt me-2"></i> Hapus Data
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <form id="delete-form-{{ $item->id }}" action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>

                            <!-- Modal Reject -->
                            @if(in_array($item->status, ['menunggu', 'disetujui']))
                            <div class="modal fade text-start" id="modalReject{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('peminjaman.reject', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-danger text-white rounded-top-4">
                                                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i> Tolak Pengajuan Peminjaman</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Anda akan menolak pengajuan <strong>{{ $item->kode_peminjaman }}</strong> oleh <strong>{{ $item->nama_peminjam }}</strong>.</p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Contoh: Alat sedang dalam perawatan atau jadwal bentrok..." required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger rounded-pill px-4">Konfirmasi Tolak</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Modal Pengembalian -->
                            @if(in_array($item->status, ['dipinjam', 'terlambat']))
                            <div class="modal fade text-start" id="modalKembali{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('peminjaman.kembalikan', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-primary text-white rounded-top-4">
                                                <h5 class="modal-title"><i class="fas fa-undo-alt me-2"></i> Form Penerimaan Pengembalian</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-info py-2 small mb-3">
                                                    <strong>Alat:</strong> {{ $item->alat->nama_alat ?? '-' }} ({{ $item->jumlah_pinjam }} Unit)<br>
                                                    <strong>Peminjam:</strong> {{ $item->nama_peminjam }}
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Kondisi Alat Saat Kembali <span class="text-danger">*</span></label>
                                                    <select name="kondisi_kembali" class="form-select" required>
                                                        <option value="Bagus">Bagus (Lengkap & Berfungsi Baik)</option>
                                                        <option value="Rusak">Rusak (Ada Kerusakan Fisik/Fungsi)</option>
                                                        <option value="Hilang">Hilang (Barang Tidak Kembali)</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Denda / Biaya Ganti Rugi (Opsional)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">Rp</span>
                                                        <input type="number" name="denda" class="form-control" placeholder="0" min="0">
                                                    </div>
                                                    <small class="text-muted">Isi jika ada denda keterlambatan atau ganti rugi kerusakan.</small>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Catatan Pengembalian</label>
                                                    <textarea name="catatan_admin" class="form-control" rows="2" placeholder="Catatan kondisi saat pengembalian..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Pengembalian</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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

@extends('layouts.app')
@section('title', 'Laporan Kerusakan & Perbaikan Alat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-tools text-danger me-2"></i> Laporan Kerusakan & Perbaikan Alat
        </h2>
        <p class="text-muted mb-0">Tiket pelaporan insiden, kerusakan inventaris lab, dan riwayat tindak lanjut pemeliharaan.</p>
    </div>
    @php
        $createRoute = match($currentRole) {
            'guru' => 'guru.kerusakan.create',
            'siswa' => 'siswa.kerusakan.create',
            default => 'kerusakan.create',
        };
    @endphp
    <a href="{{ route($createRoute) }}" class="btn btn-danger px-3 rounded-pill shadow-sm">
        <i class="fas fa-plus-circle me-1"></i> Buat Laporan Kerusakan
    </a>
</div>

<!-- Stat Cards for Admin -->
@if($currentRole === 'admin')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger me-3">
                    <i class="fas fa-exclamation-circle fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Laporan</span>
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
                    <span class="text-muted small fw-medium">Menunggu Respon</span>
                    <h4 class="mb-0 fw-bold text-warning">{{ $stats['menunggu'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-wrench fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Dalam Perbaikan</span>
                    <h4 class="mb-0 fw-bold text-primary">{{ $stats['perbaikan'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Selesai Ditangani</span>
                    <h4 class="mb-0 fw-bold text-success">{{ $stats['selesai'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i> Daftar Tiket Kerusakan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode Tiket</th>
                        <th>Alat Lab</th>
                        <th>Pelapor</th>
                        <th>Urgensi</th>
                        <th>Deskripsi Kerusakan</th>
                        <th>Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporans as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-danger">{{ $item->kode_laporan }}</td>
                        <td>
                            <strong>{{ $item->alat->nama_alat ?? 'Alat Dihapus' }}</strong>
                            @if($item->lokasi_lab)
                                <br><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>{{ $item->lokasi_lab }}</small>
                            @endif
                        </td>
                        <td>
                            <span>{{ $item->nama_pelapor }}</span>
                            <br><small class="text-muted">{{ $item->created_at->translatedFormat('d M Y H:i') }}</small>
                        </td>
                        <td>{!! $item->urgensi_badge !!}</td>
                        <td>
                            <p class="mb-0 text-truncate" style="max-width: 250px;" title="{{ $item->deskripsi_kerusakan }}">
                                {{ $item->deskripsi_kerusakan }}
                            </p>
                            @if($item->foto_bukti)
                                <a href="{{ asset('uploads/kerusakan/' . $item->foto_bukti) }}" target="_blank" class="small text-primary">
                                    <i class="fas fa-image me-1"></i>Lihat Foto
                                </a>
                            @endif
                        </td>
                        <td>{!! $item->status_badge !!}</td>
                        <td class="text-center">
                            @if($currentRole === 'admin')
                                <button type="button" class="btn btn-sm btn-primary rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTindakLanjut{{ $item->id }}">
                                    <i class="fas fa-edit me-1"></i> Tindak Lanjut
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle ms-1" onclick="confirmDelete('{{ $item->id }}')" title="Hapus Tiket">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('kerusakan.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </button>
                            @endif

                            <!-- Modal Tindak Lanjut Admin -->
                            @if($currentRole === 'admin')
                            <div class="modal fade text-start" id="modalTindakLanjut{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('kerusakan.updateStatus', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-primary text-white rounded-top-4">
                                                <h5 class="modal-title"><i class="fas fa-wrench me-2"></i> Tindak Lanjut Tiket {{ $item->kode_laporan }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-light border py-2 mb-3 small">
                                                    <strong>Alat:</strong> {{ $item->alat->nama_alat ?? '-' }}<br>
                                                    <strong>Pelapor:</strong> {{ $item->nama_pelapor }}<br>
                                                    <strong>Deskripsi:</strong> {{ $item->deskripsi_kerusakan }}
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Update Status Pemeliharaan <span class="text-danger">*</span></label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="dalam_perbaikan" {{ $item->status == 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Servis</option>
                                                        <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai Diperbaiki & Siap Pakai</option>
                                                        <option value="dihapus_inventaris" {{ $item->status == 'dihapus_inventaris' ? 'selected' : '' }}>Rusak Total (Hapus 1 unit dari Inventaris)</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Biaya Perbaikan (Rp)</label>
                                                    <input type="number" name="biaya_perbaikan" class="form-control" value="{{ old('biaya_perbaikan', $item->biaya_perbaikan) }}" min="0" placeholder="0">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Catatan / Tindakan Petugas <span class="text-danger">*</span></label>
                                                    <textarea name="tindakan_petugas" class="form-control" rows="3" placeholder="Tuliskan tindakan yang diambil laboran/teknisi..." required>{{ old('tindakan_petugas', $item->tindakan_petugas) }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Tindak Lanjut</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Modal Detail Guru / Siswa -->
                            <div class="modal fade text-start" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header bg-light rounded-top-4">
                                            <h5 class="modal-title"><i class="fas fa-info-circle text-primary me-2"></i> Detail Tiket {{ $item->kode_laporan }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="35%" class="text-muted">Alat Lab:</td>
                                                    <td class="fw-bold">{{ $item->alat->nama_alat ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Status:</td>
                                                    <td>{!! $item->status_badge !!}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Urgensi:</td>
                                                    <td>{!! $item->urgensi_badge !!}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Kerusakan:</td>
                                                    <td>{{ $item->deskripsi_kerusakan }}</td>
                                                </tr>
                                                @if($item->tindakan_petugas)
                                                <tr class="table-info">
                                                    <td class="fw-bold text-primary">Tindakan Petugas:</td>
                                                    <td class="fw-bold text-dark">{{ $item->tindakan_petugas }}</td>
                                                </tr>
                                                @endif
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

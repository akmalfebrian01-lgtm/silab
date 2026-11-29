@extends('layouts.app')
@section('title', 'Data Bahan Laboratorium')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-vial text-primary me-2"></i> Data Bahan Praktikum
        </h2>
        <p class="text-muted mb-0">Kelola inventaris bahan kimia & reagen laboratorium, monitoring batas stok menipis, dan masa kadaluarsa.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none fw-medium text-muted">PERANGKAT LABOR</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">BAHAN</li>
        </ol>
    </nav>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-vials fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Jenis Bahan</span>
                    <h4 class="mb-0 fw-bold">{{ $stats['total'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning me-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Stok Menipis</span>
                    <h4 class="mb-0 fw-bold text-warning">{{ $stats['menipis'] }} Bahan</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger me-3">
                    <i class="fas fa-skull-crossbones fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Sudah Kadaluarsa</span>
                    <h4 class="mb-0 fw-bold text-danger">{{ $stats['kadaluarsa'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Segera Expired (&lt;30hr)</span>
                    <h4 class="mb-0 fw-bold text-info">{{ $stats['hampir_kadaluarsa'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i> Daftar Bahan Laboratorium</h5>
        <a href="{{ route('bahan.create') }}" class="btn btn-primary-custom btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Bahan
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode</th>
                        <th>Nama Bahan</th>
                        <th>Status Stok</th>
                        <th>Kadaluarsa</th>
                        <th>Kondisi</th>
                        <th>Keterangan</th>
                        <th width="12%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bahans as $index => $bahan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-medium">{{ $bahan->kode_bahan }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($bahan->foto)
                                    <img src="{{ asset('storage/' . $bahan->foto) }}" alt="Foto" width="32" height="32" class="rounded-circle me-2 object-fit-cover shadow-sm">
                                @else
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 32px; height: 32px;">
                                        <i class="fas fa-flask" style="font-size: 13px;"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong class="text-dark">{{ $bahan->nama_bahan }}</strong>
                                    <br><small class="text-muted">Min. Stok: {{ $bahan->stok_minimum ?? 5 }} {{ $bahan->satuan ?? 'Unit' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{!! $bahan->status_stok_badge !!}</td>
                        <td>{!! $bahan->status_kadaluarsa_badge !!}</td>
                        <td>
                            @if($bahan->kondisi == 'Bagus')
                                <span class="badge bg-success bg-opacity-75 px-2 py-1"><i class="fas fa-check-circle me-1"></i> {{ $bahan->kondisi }}</span>
                            @else
                                <span class="badge bg-danger bg-opacity-75 px-2 py-1"><i class="fas fa-times-circle me-1"></i> {{ $bahan->kondisi }}</span>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ \Illuminate\Support\Str::limit($bahan->keterangan, 30) ?: '-' }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('bahan.edit', $bahan->id) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $bahan->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $bahan->id }}" action="{{ route('bahan.destroy', $bahan->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

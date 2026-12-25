@extends('layouts.app')
@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-book text-primary me-2"></i> Data Mata Pelajaran Praktikum
        </h2>
        <p class="text-muted mb-0">Kelola daftar mata pelajaran terpisah untuk Lab Kimia, Biologi, dan Fisika.</p>
    </div>
    <a href="{{ route('mapel.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
        <i class="fas fa-plus-circle me-1"></i> Tambah Mapel
    </a>
</div>

<!-- Quick Lab Filter Badges -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('mapel.index') }}" class="btn btn-sm {{ !request('kategori_lab') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Semua Lab</a>
    <a href="{{ route('mapel.index', ['kategori_lab' => 'Kimia']) }}" class="btn btn-sm {{ request('kategori_lab') == 'Kimia' ? 'btn-warning text-dark' : 'btn-outline-warning' }} rounded-pill px-3"><i class="fas fa-vial me-1"></i> Lab Kimia</a>
    <a href="{{ route('mapel.index', ['kategori_lab' => 'Biologi']) }}" class="btn btn-sm {{ request('kategori_lab') == 'Biologi' ? 'btn-success' : 'btn-outline-success' }} rounded-pill px-3"><i class="fas fa-dna me-1"></i> Lab Biologi</a>
    <a href="{{ route('mapel.index', ['kategori_lab' => 'Fisika']) }}" class="btn btn-sm {{ request('kategori_lab') == 'Fisika' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3"><i class="fas fa-atom me-1"></i> Lab Fisika</a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list me-2"></i> Daftar Mata Pelajaran & Guru Pengampu</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode Mapel</th>
                        <th>Kategori Lab</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Deskripsi Silabus</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mapels as $index => $mapel)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $mapel->kode_mapel }}</td>
                        <td>{!! $mapel->kategori_badge !!}</td>
                        <td class="fw-bold text-dark">{{ $mapel->nama_mapel }}</td>
                        <td>
                            @if($mapel->guru)
                                <span class="fw-medium text-dark"><i class="fas fa-chalkboard-teacher text-primary me-1"></i> {{ $mapel->guru->nama }}</span>
                            @else
                                <span class="text-muted fst-italic">Belum Ditentukan</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($mapel->deskripsi ?? '-', 45) }}</td>
                        <td class="text-center">
                            <a href="{{ route('mapel.edit', $mapel->id) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $mapel->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $mapel->id }}" action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data mata pelajaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $mapels->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-chalkboard-teacher text-primary me-2"></i> Data Guru
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none fw-medium text-muted">USERS</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">GURU</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i> Daftar Guru</h5>
        <a href="{{ route('guru.create') }}" class="btn btn-primary-custom btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-plus me-1"></i> Create
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>No. Induk</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Akun</th>
                        <th>Gender</th>
                        <th width="15%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gurus as $index => $guru)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-medium">{{ $guru->no_induk }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($guru->foto)
                                    <img src="{{ asset('uploads/guru/' . $guru->foto) }}" alt="Foto" width="30" height="30" class="rounded-circle me-2 object-fit-cover shadow-sm">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($guru->nama) }}&background=random" alt="Avatar" width="30" height="30" class="rounded-circle me-2 shadow-sm">
                                @endif
                                {{ $guru->nama }}
                            </div>
                        </td>
                        <td>{{ $guru->username }}</td>
                        <td>{{ $guru->telepon }}</td>
                        <td>
                            @if($guru->status == 'PNS')
                                <span class="badge bg-success bg-opacity-75 px-2 py-1">{{ $guru->status }}</span>
                            @elseif($guru->status == 'Honorer')
                                <span class="badge bg-warning bg-opacity-75 text-dark px-2 py-1">{{ $guru->status }}</span>
                            @else
                                <span class="badge bg-info bg-opacity-75 text-dark px-2 py-1">{{ $guru->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if($guru->menungguPersetujuan())
                                <span class="badge bg-warning text-dark px-2 py-1"><i class="fas fa-clock me-1"></i> Menunggu</span>
                            @else
                                <span class="badge bg-success px-2 py-1"><i class="fas fa-check-circle me-1"></i> Disetujui</span>
                            @endif
                        </td>
                        <td>
                            @if($guru->gender == 'Laki-laki')
                                <i class="fas fa-mars text-primary me-1"></i>
                            @else
                                <i class="fas fa-venus text-danger me-1"></i>
                            @endif
                            {{ $guru->gender }}
                        </td>
                        <td class="text-center">
                            @if($guru->menungguPersetujuan())
                                <form action="{{ route('guru.approve', $guru->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui akun guru ini agar bisa login?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm rounded shadow-sm" title="Setujui Akun">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete({{ $guru->id }})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $guru->id }}" action="{{ route('guru.destroy', $guru->id) }}" method="POST" class="d-none">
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

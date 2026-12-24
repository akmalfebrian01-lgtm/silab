@extends('layouts.app')
@section('title', 'Data Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold"><i class="fas fa-user-shield text-primary me-2"></i> Data Admin</h2>
    <a href="{{ route('admin.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm"><i class="fas fa-plus me-1"></i> Tambah Admin</a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    @php $sendiri = $admin->is(Auth::guard('web')->user()); @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-medium">{{ $admin->name }} @if($sendiri)<span class="badge bg-primary-subtle text-primary">Anda</span>@endif</td>
                        <td>{{ $admin->email }}</td>
                        <td class="text-center">
                            <a href="{{ $sendiri ? route('profil.edit') : route('admin.edit', $admin) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @unless($sendiri)
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete({{ $admin->id }})"><i class="fas fa-trash-alt"></i></button>
                            <form id="delete-form-{{ $admin->id }}" action="{{ route('admin.destroy', $admin) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                            @endunless
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

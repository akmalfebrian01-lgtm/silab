@extends('layouts.app')
@section('title', $admin->exists ? 'Edit Admin' : 'Tambah Admin')

@section('content')
<h2 class="mb-4 text-dark fw-bold"><i class="fas fa-user-shield text-primary me-2"></i> {{ $admin->exists ? 'Edit Admin' : 'Tambah Admin' }}</h2>

<div class="row">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ $admin->exists ? route('admin.update', $admin) : route('admin.store') }}" method="POST">
                    @csrf
                    @if($admin->exists) @method('PUT') @endif

                    @include('profil.input', ['name' => 'name', 'label' => 'Nama', 'value' => $admin->name, 'required' => true])
                    @include('profil.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $admin->email, 'required' => true])
                    @include('profil.input', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => !$admin->exists, 'hint' => $admin->exists ? 'Kosongkan kalau tidak diganti.' : 'Minimal 8 karakter.'])
                    @include('profil.input', ['name' => 'password_confirmation', 'label' => 'Ulangi Password', 'type' => 'password', 'required' => !$admin->exists])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm"><i class="fas fa-save me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

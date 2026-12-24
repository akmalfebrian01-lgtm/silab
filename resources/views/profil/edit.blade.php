@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<h2 class="mb-4 text-dark fw-bold"><i class="fas fa-user-circle text-primary me-2"></i> Profil Saya</h2>

<form action="{{ route('profil.update') }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Data Diri</h5>
                    @if($guard === 'web')
                        @include('profil.input', ['name' => 'name', 'label' => 'Nama', 'value' => $user->name, 'required' => true])
                        @include('profil.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email, 'required' => true])
                    @else
                        <dl class="row mb-3">
                            <dt class="col-4 text-secondary">Nama</dt><dd class="col-8">{{ $user->nama }}</dd>
                            <dt class="col-4 text-secondary">Username</dt><dd class="col-8">{{ $user->username }}</dd>
                            @if($guard === 'guru')
                                <dt class="col-4 text-secondary">NIP</dt><dd class="col-8">{{ $user->no_induk }}</dd>
                                <dt class="col-4 text-secondary">Status</dt><dd class="col-8">{{ $user->status }}</dd>
                            @else
                                <dt class="col-4 text-secondary">NIS</dt><dd class="col-8">{{ $user->nis }}</dd>
                                <dt class="col-4 text-secondary">Kelas</dt><dd class="col-8">{{ $user->kelas }}</dd>
                            @endif
                        </dl>
                        <p class="small text-muted">Kalau ada data di atas yang salah, hubungi admin.</p>
                        @include('profil.input', ['name' => 'telepon', 'label' => 'Telepon', 'value' => $user->telepon, 'required' => true])
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100" id="ganti-password">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Ganti Password</h5>
                    <p class="small text-muted">Kosongkan kalau tidak diganti.</p>
                    @include('profil.input', ['name' => 'password_lama', 'label' => 'Password Lama', 'type' => 'password'])
                    @include('profil.input', ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password', 'hint' => 'Minimal 8 karakter.'])
                    @include('profil.input', ['name' => 'password_confirmation', 'label' => 'Ulangi Password Baru', 'type' => 'password'])
                </div>
            </div>
        </div>
    </div>
    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm"><i class="fas fa-save me-1"></i> Simpan</button>
    </div>
</form>
@endsection

@php
    $currentUser = null;
    $logoutRoute = 'logout';
    
    if (Auth::guard('guru')->check()) {
        $currentUser = Auth::guard('guru')->user();
    } elseif (Auth::guard('siswa')->check()) {
        $currentUser = Auth::guard('siswa')->user();
    } else {
        $currentUser = Auth::user();
    }
    
    $displayName = $currentUser ? ($currentUser->nama ?? $currentUser->name ?? 'User') : 'User';
@endphp
<nav class="topbar sticky-top">
    <div class="d-flex align-items-center">
        <button type="button" id="sidebarCollapse" class="btn btn-light shadow-sm bg-white" style="border-radius: 8px;">
            <i class="fas fa-bars text-secondary"></i>
        </button>
        <span class="system-title ms-3">Sistem Informasi Laboratorium</span>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        @if(Auth::guard('web')->check())
        @php $totalNotif = ($pendingReservasiCount ?? 0) + ($pendingGuruCount ?? 0) + ($pendingPeminjamanCount ?? 0); @endphp
        <!-- Admin Notification Bell: akun guru, peminjaman alat & booking lab -->
        <div class="dropdown">
            <button type="button" id="adminNotifBell" class="btn btn-light position-relative rounded-circle border shadow-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                <i class="fas fa-bell text-secondary"></i>
                <span id="adminNotifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $totalNotif > 0 ? '' : 'd-none' }}" style="font-size: 10px;">
                    {{ $totalNotif }}
                </span>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-0" style="width: 330px; max-width: 90vw; border-radius: 12px; overflow: hidden;">
                <div class="px-3 py-2 bg-primary bg-opacity-10 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-dark"><i class="fas fa-bell text-primary me-1"></i> Notifikasi</span>
                    <span id="adminNotifHeaderCount" class="badge bg-danger rounded-pill">{{ $totalNotif }} Baru</span>
                </div>
                <div style="max-height: 380px; overflow-y: auto;">
                <div id="adminNotifGuru" class="{{ ($pendingGuruCount ?? 0) > 0 ? '' : 'd-none' }}">
                    <div class="px-3 py-1 bg-light border-bottom fw-bold text-secondary" style="font-size: 11px;">AKUN GURU MENUNGGU (<span id="adminNotifGuruCount">{{ $pendingGuruCount ?? 0 }}</span>)</div>
                    <div id="adminNotifGuruList">
                        @foreach($pendingGurus ?? [] as $guruBaru)
                            <a href="{{ route('guru.index') }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="fw-semibold small text-dark">{{ $guruBaru->nama }}</span>
                                    <small class="text-muted" style="font-size: 10px;">{{ $guruBaru->created_at ? $guruBaru->created_at->diffForHumans() : '' }}</small>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 11px;"><i class="fas fa-id-card me-1"></i>NIP {{ $guruBaru->no_induk }} &bull; {{ $guruBaru->status }}</div>
                            </a>
                        @endforeach
                    </div>
                    <div class="p-2 text-center border-bottom">
                        <a href="{{ route('guru.index') }}" class="small fw-semibold text-primary text-decoration-none">Kelola Data Guru &rarr;</a>
                    </div>
                </div>
                <div id="adminNotifPinjam" class="{{ ($pendingPeminjamanCount ?? 0) > 0 ? '' : 'd-none' }}">
                    <div class="px-3 py-1 bg-light border-bottom fw-bold text-secondary" style="font-size: 11px;">PEMINJAMAN ALAT (<span id="adminNotifPinjamCount">{{ $pendingPeminjamanCount ?? 0 }}</span>)</div>
                    <div id="adminNotifPinjamList">
                        @foreach($pendingPeminjamans ?? [] as $pinjam)
                            <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="fw-semibold small text-dark">{{ $pinjam->nama_peminjam }}</span>
                                    <small class="text-muted" style="font-size: 10px;">{{ $pinjam->created_at ? $pinjam->created_at->diffForHumans() : '' }}</small>
                                </div>
                                <div class="small text-secondary mt-1">{{ $pinjam->alat->nama_alat ?? '-' }} &bull; {{ $pinjam->jumlah_pinjam }} unit</div>
                                <div class="text-muted mt-1" style="font-size: 11px;"><i class="far fa-calendar-alt me-1"></i>{{ $pinjam->tgl_pinjam->translatedFormat('d M Y') }} - {{ $pinjam->tgl_kembali_rencana->translatedFormat('d M Y') }}</div>
                                @if($pinjam->stokCukup())
                                    <div class="text-success fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-check-circle me-1"></i>Stok cukup ({{ $pinjam->sisaStok() }})</div>
                                @else
                                    <div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-exclamation-triangle me-1"></i>Stok kurang ({{ $pinjam->sisaStok() }})</div>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    <div class="p-2 text-center border-bottom">
                        <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}" class="small fw-semibold text-primary text-decoration-none">Kelola Peminjaman Alat &rarr;</a>
                    </div>
                </div>
                <div class="px-3 py-1 bg-light border-bottom fw-bold text-secondary" style="font-size: 11px;">BOOKING LAB (<span id="adminNotifBookingCount">{{ $pendingReservasiCount ?? 0 }}</span>)</div>
                <div id="adminNotifList">
                    @forelse($pendingReservasis ?? [] as $rsv)
                        <a href="{{ route('reservasi.index') }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="fw-semibold small text-dark">{{ $rsv->nama_pemohon }}</span>
                                <small class="text-muted" style="font-size: 10px;">{{ $rsv->created_at ? $rsv->created_at->diffForHumans() : '' }}</small>
                            </div>
                            <div class="small text-secondary mt-1">
                                Booking <span class="badge bg-info-subtle text-info">{{ $rsv->lokasi }}</span> — {{ Str::limit($rsv->judul, 32) }}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                <i class="far fa-calendar-alt me-1"></i>{{ $rsv->tanggal->translatedFormat('d M Y') }} &bull; {{ \Carbon\Carbon::parse($rsv->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($rsv->waktu_selesai)->format('H:i') }}
                            </div>
                            @if($rsv->daftar_alat)
                                <div class="small text-secondary mt-1"><i class="fas fa-toolbox me-1"></i>{{ $rsv->daftar_alat }}</div>
                                @if($rsv->alatKurang())
                                    <div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-exclamation-triangle me-1"></i>Stok alat kurang</div>
                                @endif
                            @endif
                            @if($rsv->sudahLewat())
                                <div class="text-secondary fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-history me-1"></i>Waktu sudah lewat</div>
                            @elseif($rsv->bentrokJadwal())
                                <div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-exclamation-triangle me-1"></i>Bentrok dengan jadwal lain</div>
                            @else
                                <div class="text-success fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-check-circle me-1"></i>Jadwal kosong</div>
                            @endif
                        </a>
                    @empty
                        <div class="p-3 text-center text-muted small">
                            <i class="fas fa-check-circle text-success me-1"></i> Tidak ada pengajuan booking lab baru.
                        </div>
                    @endforelse
                </div>
                </div>
                <div class="p-2 text-center bg-light">
                    <a href="{{ route('reservasi.index') }}" class="small fw-semibold text-primary text-decoration-none">
                        Kelola Semua Reservasi Lab &rarr;
                    </a>
                </div>
            </div>
        </div>
        @elseif($currentUser)
        @php $belumDibaca = $currentUser->unreadNotifications()->count(); @endphp
        <!-- Lonceng Guru & Siswa: hasil booking lab & peminjaman alat -->
        <div class="dropdown">
            <button type="button" id="userNotifBell" class="btn btn-light position-relative rounded-circle border shadow-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                <i class="fas fa-bell text-secondary"></i>
                <span id="userNotifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $belumDibaca > 0 ? '' : 'd-none' }}" style="font-size: 10px;">{{ $belumDibaca }}</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-0" style="width: 330px; max-width: 90vw; border-radius: 12px; overflow: hidden;">
                <div class="px-3 py-2 bg-primary bg-opacity-10 border-bottom fw-bold small text-dark"><i class="fas fa-bell text-primary me-1"></i> Notifikasi</div>
                <div id="userNotifList" style="max-height: 380px; overflow-y: auto;">
                    @include('partials.notifikasi_list', ['notifikasis' => $currentUser->notifications()->take(10)->get()])
                </div>
            </div>
        </div>
        @endif

        <div class="user-dropdown dropdown">
            <a class="nav-link dropdown-toggle text-dark d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="d-none d-md-inline me-2 fw-medium">{{ $displayName }}</span>
                <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=0b86c8&color=fff&rounded=true" alt="User" width="35" class="rounded-circle border">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                <li><a class="dropdown-item py-2" href="{{ route('profil.edit') }}"><i class="fas fa-user-circle me-2 text-primary"></i> Profil Saya</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('profil.edit') }}#ganti-password"><i class="fas fa-key me-2 text-secondary"></i> Ganti Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route($logoutRoute) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger" style="background: none; border: none; width: 100%; text-align: left;"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

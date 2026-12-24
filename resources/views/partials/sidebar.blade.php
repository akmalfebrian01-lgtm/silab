@php
    $currentUser = null;
    $currentRole = '';
    $dashboardRoute = 'dashboard';
    $logoutRoute = 'logout';
    
    if (Auth::guard('guru')->check()) {
        $currentUser = Auth::guard('guru')->user();
        $currentRole = 'guru';
        $dashboardRoute = 'guru.dashboard';
    } elseif (Auth::guard('siswa')->check()) {
        $currentUser = Auth::guard('siswa')->user();
        $currentRole = 'siswa';
        $dashboardRoute = 'siswa.dashboard';
    } else {
        $currentUser = Auth::user();
        $currentRole = $currentUser->role ?? 'admin';
        $dashboardRoute = 'dashboard';
    }
    
    $displayName = $currentUser ? ($currentUser->nama ?? $currentUser->name ?? 'User') : 'User';
@endphp
<nav id="sidebar">
    <div class="sidebar-header d-flex justify-content-between justify-content-md-center align-items-center">
        <h4 class="text-white mb-0" style="font-weight: 700; letter-spacing: 1px;">SILAB</h4>
        <button type="button" id="sidebarClose" class="btn btn-sm text-white d-md-none p-1 border-0" aria-label="Tutup Menu">
            <i class="fas fa-times fs-5"></i>
        </button>
    </div>
    
    <!-- User Profile Section -->
    <div class="sidebar-profile">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=fff&color=0b86c8&rounded=true" alt="User Avatar">
        <p class="user-name text-white">{{ $displayName }}</p>
        <p class="user-role">{{ ucfirst($currentRole) }}</p>
        <div class="status">
            <i class="fas fa-circle" style="font-size: 10px;"></i> Online
        </div>
    </div>

    <!-- Sidebar Menu -->
    <ul class="list-unstyled components">
        <li class="{{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
            <a href="{{ route($dashboardRoute) }}"><i class="fas fa-home"></i> Home</a>
        </li>
        
        @if($currentRole != 'siswa')
        <!-- Users Dropdown -->
        @php
            $isUsersActive = request()->routeIs('guru.*') || request()->routeIs('siswa.*') || request()->is('admin*');
        @endphp
        <li class="{{ $isUsersActive ? 'active' : '' }}">
            <a href="#usersSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isUsersActive ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-users"></i> Users
            </a>
            <ul class="collapse list-unstyled {{ $isUsersActive ? 'show' : '' }}" id="usersSubmenu">
                @if($currentRole == 'admin')
                <li>
                    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-user-shield"></i> Data Admin</a>
                </li>
                <li>
                    <a href="{{ route('guru.index') }}" class="{{ request()->routeIs('guru.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-chalkboard-teacher"></i> Data Guru <span id="sidebarGuruBadge" class="badge bg-danger rounded-pill ms-1 {{ ($pendingGuruCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingGuruCount ?? 0 }}</span></a>
                </li>
                @endif
                <li>
                    <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-user-graduate"></i> Data Siswa</a>
                </li>
            </ul>
        </li>

        <!-- Perangkat Labor Dropdown -->
        <li class="{{ request()->is('alat*') || request()->is('bahan*') || request()->is('kerusakan*') || request()->is('guru/kerusakan*') ? 'active' : '' }}">
            <a href="#laborSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('alat*') || request()->is('bahan*') || request()->is('kerusakan*') || request()->is('guru/kerusakan*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-flask"></i> Perangkat Labor
            </a>
            <ul class="collapse list-unstyled {{ request()->is('alat*') || request()->is('bahan*') || request()->is('kerusakan*') || request()->is('guru/kerusakan*') ? 'show' : '' }}" id="laborSubmenu">
                <li>
                    <a href="{{ route('alat.index') }}" class="{{ request()->is('alat*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-toolbox"></i> Data Alat</a>
                </li>
                <li>
                    <a href="{{ route('bahan.index') }}" class="{{ request()->is('bahan*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-vial"></i> Data Bahan</a>
                </li>
                <li>
                    <a href="{{ route($currentRole == 'guru' ? 'guru.kerusakan.index' : 'kerusakan.index') }}" class="{{ request()->is('*kerusakan*') ? 'text-white fw-bold' : '' }}">
                        <i class="fas fa-tools"></i> {{ $currentRole == 'admin' ? 'Tiket Kerusakan' : 'Lapor Kerusakan' }}
                    </a>
                </li>
            </ul>
        </li>

        <!-- Akademik Dropdown -->
        <li class="{{ request()->is('kelas*') || request()->is('mapel*') || request()->is('presensi*', 'guru/presensi*') ? 'active' : '' }}">
            <a href="#akademikSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('kelas*') || request()->is('mapel*') || request()->is('presensi*', 'guru/presensi*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-school"></i> Akademik
            </a>
            <ul class="collapse list-unstyled {{ request()->is('kelas*') || request()->is('mapel*') || request()->is('presensi*', 'guru/presensi*') ? 'show' : '' }}" id="akademikSubmenu">
                @if($currentRole == 'admin')
                <li>
                    <a href="{{ route('kelas.index') }}" class="{{ request()->is('kelas*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-door-open"></i> Data Kelas</a>
                </li>
                <li>
                    <a href="{{ route('mapel.index') }}" class="{{ request()->is('mapel*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-book"></i> Data Mata Pelajaran</a>
                </li>
                <li>
                    <a href="{{ route('presensi.index') }}" class="{{ request()->is('presensi*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-clipboard-check"></i> Presensi Lab</a>
                </li>
                @else
                <li>
                    <a href="{{ route('guru.presensi.index') }}" class="{{ request()->is('guru/presensi*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-clipboard-check"></i> Presensi Siswa</a>
                </li>
                @endif
            </ul>
        </li>

        <!-- Nilai Praktikum -->
        <li class="{{ request()->is('nilai*') || request()->is('guru/nilai*') ? 'active' : '' }}">
            <a href="{{ route($currentRole == 'guru' ? 'guru.nilai.index' : 'nilai.index') }}">
                <i class="fas fa-star"></i> Penilaian Praktikum
            </a>
        </li>
        @else
        <!-- Siswa Menu: Nilai & Presensi Saya -->
        <li class="{{ request()->is('siswa/nilai*') ? 'active' : '' }}">
            <a href="{{ route('siswa.nilai.index') }}">
                <i class="fas fa-star"></i> Nilai & Presensi Saya
            </a>
        </li>
        <li class="{{ request()->is('siswa/kerusakan*') ? 'active' : '' }}">
            <a href="{{ route('siswa.kerusakan.index') }}">
                <i class="fas fa-tools"></i> Lapor Kerusakan
            </a>
        </li>
        @endif

        <!-- Peminjaman Alat Menu -->
        @if($currentRole == 'admin')
        <li class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
            <a href="#peminjamanSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('peminjaman*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-hand-holding"></i> Peminjaman Alat
                <span id="sidebarPinjamBadge" class="badge bg-danger rounded-pill ms-1 {{ ($pendingPeminjamanCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingPeminjamanCount ?? 0 }}</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('peminjaman*') ? 'show' : '' }}" id="peminjamanSubmenu">
                <li>
                    <a href="{{ route('peminjaman.create') }}" class="{{ request()->routeIs('peminjaman.create') ? 'text-white fw-bold' : '' }}"><i class="fas fa-plus"></i> Catat Peminjaman</a>
                </li>
                <li>
                    <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.index') ? 'text-white fw-bold' : '' }}"><i class="fas fa-clipboard-list"></i> Transaksi Pinjam</a>
                </li>
            </ul>
        </li>
        @elseif($currentRole == 'guru')
        <li class="{{ request()->is('guru/peminjaman*') ? 'active' : '' }}">
            <a href="{{ route('guru.peminjaman.index') }}"><i class="fas fa-hand-holding"></i> Peminjaman Alat</a>
        </li>
        @elseif($currentRole == 'siswa')
        <li class="{{ request()->is('siswa/peminjaman*') ? 'active' : '' }}">
            <a href="{{ route('siswa.peminjaman.index') }}"><i class="fas fa-hand-holding"></i> Pinjam Alat</a>
        </li>
        @endif

        @if($currentRole == 'admin')
        <!-- Jadwal & Booking Lab Dropdown (Admin) -->
        @php $isJadwalActive = request()->routeIs('jadwal.*', 'reservasi.*', 'kalender.*'); @endphp
        <li class="{{ $isJadwalActive ? 'active' : '' }}">
            <a href="#jadwalSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isJadwalActive ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-calendar-alt"></i> Jadwal &amp; Booking
                <span id="sidebarJadwalBadge" class="badge bg-danger rounded-pill ms-1 {{ ($pendingReservasiCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingReservasiCount ?? 0 }}</span>
            </a>
            <ul class="collapse list-unstyled {{ $isJadwalActive ? 'show' : '' }}" id="jadwalSubmenu">
                <li>
                    <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-calendar-alt"></i> Kalender Lab</a>
                </li>
                <li>
                    <a href="{{ route('reservasi.index') }}" class="{{ request()->routeIs('reservasi.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-calendar-check"></i> Pengajuan <span id="sidebarReservasiBadge" class="badge bg-danger rounded-pill ms-1 {{ ($pendingReservasiCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingReservasiCount ?? 0 }}</span></a>
                </li>
                <li>
                    <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.index', 'jadwal.edit') ? 'text-white fw-bold' : '' }}"><i class="fas fa-calendar-week"></i> Data Jadwal</a>
                </li>
                <li>
                    <a href="{{ route('jadwal.create') }}" class="{{ request()->routeIs('jadwal.create') ? 'text-white fw-bold' : '' }}"><i class="fas fa-plus"></i> Tambah Jadwal</a>
                </li>
            </ul>
        </li>
        @else
        <!-- Jadwal Laboratorium Dropdown -->
        <li class="{{ request()->is('jadwal*', 'guru/jadwal*', 'kalender-lab') ? 'active' : '' }}">
            <a href="#jadwalSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('jadwal*', 'guru/jadwal*', 'kalender-lab') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-calendar-alt"></i> Jadwal Laboratorium
            </a>
            <ul class="collapse list-unstyled {{ request()->is('jadwal*', 'guru/jadwal*', 'kalender-lab') ? 'show' : '' }}" id="jadwalSubmenu">
                <li>
                    <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'text-white fw-bold' : '' }}"><i class="fas fa-calendar-alt"></i> Kalender Lab</a>
                </li>
                @if($currentRole != 'siswa')
                <li>
                    <a href="{{ route('guru.jadwal.index') }}" class="{{ request()->routeIs('guru.jadwal.index') ? 'text-white fw-bold' : '' }}"><i class="fas fa-calendar-week"></i> Data Jadwal</a>
                </li>
                @else
                <li>
                    <a href="{{ route('siswa.dashboard') }}"><i class="fas fa-calendar-week"></i> Lihat Jadwal</a>
                </li>
                @endif
            </ul>
        </li>

        <!-- Booking Lab (Guru & Siswa) -->
        @if($currentRole == 'guru')
        <li class="{{ request()->is('guru/reservasi*') ? 'active' : '' }}">
            <a href="{{ route('guru.reservasi.index') }}">
                <i class="fas fa-calendar-plus"></i> Booking Lab
            </a>
        </li>
        @elseif($currentRole == 'siswa')
        <li class="{{ request()->is('siswa/reservasi*') ? 'active' : '' }}">
            <a href="{{ route('siswa.reservasi.index') }}">
                <i class="fas fa-calendar-plus"></i> Booking Lab
            </a>
        </li>
        @endif
        @endif

        <!-- Modul Pembelajaran Dropdown -->
        <li class="{{ request()->is('modul*') || request()->is('guru/modul*') ? 'active' : '' }}">
            <a href="#modulSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('modul*') || request()->is('guru/modul*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fas fa-book-reader"></i> Modul Pembelajaran
            </a>
            <ul class="collapse list-unstyled {{ request()->is('modul*') || request()->is('guru/modul*') ? 'show' : '' }}" id="modulSubmenu">
                @if($currentRole != 'siswa')
                <li>
                    <a href="{{ route($currentRole == 'guru' ? 'guru.modul.create' : 'modul.create') }}" class="{{ request()->routeIs('*.modul.create') ? 'text-white fw-bold' : '' }}"><i class="fas fa-upload"></i> Upload Modul</a>
                </li>
                <li>
                    <a href="{{ route($currentRole == 'guru' ? 'guru.modul.index' : 'modul.index') }}" class="{{ request()->routeIs('*.modul.index') ? 'text-white fw-bold' : '' }}"><i class="fas fa-list"></i> Daftar Modul</a>
                </li>
                @else
                <li>
                    <a href="{{ route('siswa.dashboard') }}"><i class="fas fa-list"></i> Daftar Modul</a>
                </li>
                @endif
            </ul>
        </li>

        @if($currentRole == 'admin')
        <!-- Rekap Pemakaian Lab (Spreadsheet) -->
        <li class="{{ request()->is('rekap-pemakaian-lab*') ? 'active' : '' }}">
            <a href="{{ route('rekap.index') }}">
                <i class="fas fa-file-excel text-success"></i> Rekap Pemakaian Lab
            </a>
        </li>

        <!-- Audit Log Aktivitas -->
        <li class="{{ request()->is('activity-log*') ? 'active' : '' }}">
            <a href="{{ route('activity-log.index') }}">
                <i class="fas fa-history"></i> Log Aktivitas
            </a>
        </li>
        @endif

        <!-- Logout -->
        <li>
            <a href="#" class="text-danger" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="sidebar-logout-form" action="{{ route($logoutRoute) }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</nav>

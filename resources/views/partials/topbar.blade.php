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
    
    <div class="user-dropdown dropdown">
        <a class="nav-link dropdown-toggle text-dark d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="d-none d-md-inline me-2 fw-medium">{{ $displayName }}</span>
            <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=0b86c8&color=fff&rounded=true" alt="User" width="35" class="rounded-circle border">
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user-circle me-2 text-primary"></i> Profil Saya</a></li>
            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2 text-secondary"></i> Pengaturan</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route($logoutRoute) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item py-2 text-danger" style="background: none; border: none; width: 100%; text-align: left;"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

@php $prefix = Auth::guard('guru')->check() ? 'guru' : 'siswa'; @endphp
@forelse($notifikasis as $notif)
    @php
        [$warna, $ikon] = match($notif->data['hasil'] ?? '') {
            'disetujui' => ['success', 'fa-check-circle'],
            'ditolak' => ['danger', 'fa-times-circle'],
            default => ['warning', 'fa-calendar-alt'],
        };
        $menu = ($notif->data['menu'] ?? '') === 'peminjaman' ? 'peminjaman' : 'reservasi';
    @endphp
    <a href="{{ route($prefix . '.' . $menu . '.index') }}" class="dropdown-item py-2 px-3 border-bottom text-wrap {{ $notif->read_at ? '' : 'bg-primary bg-opacity-10' }}">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <span class="fw-semibold small text-dark"><i class="fas {{ $ikon }} text-{{ $warna }} me-1"></i>{{ $notif->data['judul'] ?? '' }}</span>
            <small class="text-muted text-nowrap" style="font-size: 10px;">{{ $notif->created_at->diffForHumans() }}</small>
        </div>
        <div class="small text-secondary mt-1">{{ $notif->data['pesan'] ?? '' }}</div>
    </a>
@empty
    <div class="p-3 text-center text-muted small">Belum ada notifikasi.</div>
@endforelse

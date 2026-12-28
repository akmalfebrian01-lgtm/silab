<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Laboratorium - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    @stack('styles')
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebarOverlay" class="sidebar-overlay"></div>

        <!-- Page Content -->
        <div id="content">
            <!-- Topbar -->
            @include('partials.topbar')

            <!-- Main Content Area -->
            <div class="container-fluid p-3 p-md-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
            
            <!-- Footer -->
            <footer class="text-center py-3 text-muted mt-5">
                <small>&copy; {{ date('Y') }} Sistem Informasi Laboratorium. All Rights Reserved.</small>
            </footer>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Chart.js for Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SweetAlert2 for Delete Confirmation (Optional but good) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Sidebar toggle (Desktop push / Mobile overlay drawer)
            function closeMobileSidebar() {
                $('#sidebar').removeClass('toggled');
                $('#sidebarOverlay').removeClass('show');
            }

            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('toggled');
                if (window.innerWidth <= 768) {
                    $('#sidebarOverlay').toggleClass('show', $('#sidebar').hasClass('toggled'));
                }
            });

            $('#sidebarOverlay, #sidebarClose').on('click', function() {
                closeMobileSidebar();
            });

            $(window).on('resize', function() {
                if (window.innerWidth > 768) {
                    $('#sidebarOverlay').removeClass('show');
                }
            });
            
            // Suppress DataTables alert popups
            if ($.fn.dataTable) {
                $.fn.dataTable.ext.errMode = 'none';
            }

            // Initialize DataTables by default if table has .datatable class
            if($('.datatable').length) {
                $('.datatable').DataTable({
                    responsive: true,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Data tidak ditemukan",
                        zeroRecords: "Pencarian tidak menemukan hasil",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    }
                });
            }
        });

        // Escape teks dari pengguna sebelum dimasukkan ke innerHTML
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[c]);
        }

        // Function for Delete Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
        @if(Auth::guard('web')->check())
        // Live Polling Notifikasi Akun Guru, Peminjaman Alat & Reservasi Lab untuk Admin (setiap 15 detik)
        function refreshAdminReservasiNotif() {
            fetch('{{ route('admin.notifikasi.reservasi') }}', { headers: { 'Accept': 'application/json' } })
                .then(res => res.ok ? res.json() : null)
                .then(data => {
                    if (!data) return;
                    const total = data.count + data.guru_count + data.pinjam_count;
                    const hdrBadge = document.getElementById('adminNotifHeaderCount');
                    const guruSection = document.getElementById('adminNotifGuru');
                    const guruList = document.getElementById('adminNotifGuruList');
                    const pinjamSection = document.getElementById('adminNotifPinjam');
                    const pinjamList = document.getElementById('adminNotifPinjamList');
                    const list = document.getElementById('adminNotifList');

                    Object.entries({
                        adminNotifBadge: total,
                        sidebarReservasiBadge: data.count,
                        sidebarJadwalBadge: data.count,
                        sidebarGuruBadge: data.guru_count,
                        sidebarPinjamBadge: data.pinjam_count,
                    }).forEach(([id, jumlah]) => {
                        const el = document.getElementById(id);
                        if (!el) return;
                        el.textContent = jumlah;
                        el.classList.toggle('d-none', jumlah <= 0);
                    });
                    if (hdrBadge) hdrBadge.textContent = total + ' Baru';

                    if (guruSection && guruList) {
                        guruSection.classList.toggle('d-none', data.guru_count <= 0);
                        document.getElementById('adminNotifGuruCount').textContent = data.guru_count;
                        document.getElementById('adminNotifBookingCount').textContent = data.count;
                        guruList.innerHTML = data.guru_items.map(guru => `
                            <a href="{{ route('guru.index') }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="fw-semibold small text-dark">${escapeHtml(guru.nama)}</span>
                                    <small class="text-muted" style="font-size: 10px;">${escapeHtml(guru.time_ago)}</small>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 11px;"><i class="fas fa-id-card me-1"></i>NIP ${escapeHtml(guru.no_induk)} &bull; ${escapeHtml(guru.status)}</div>
                            </a>
                        `).join('');
                    }

                    if (pinjamSection && pinjamList) {
                        pinjamSection.classList.toggle('d-none', data.pinjam_count <= 0);
                        document.getElementById('adminNotifPinjamCount').textContent = data.pinjam_count;
                        pinjamList.innerHTML = data.pinjam_items.map(pinjam => `
                            <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="fw-semibold small text-dark">${escapeHtml(pinjam.nama)}</span>
                                    <small class="text-muted" style="font-size: 10px;">${escapeHtml(pinjam.time_ago)}</small>
                                </div>
                                <div class="small text-secondary mt-1">${escapeHtml(pinjam.alat)} &bull; ${escapeHtml(pinjam.jumlah)} unit</div>
                                <div class="text-muted mt-1" style="font-size: 11px;"><i class="far fa-calendar-alt me-1"></i>${escapeHtml(pinjam.tanggal)}</div>
                                <div class="${pinjam.stok_cukup ? 'text-success' : 'text-danger'} fw-semibold mt-1" style="font-size: 11px;"><i class="fas ${pinjam.stok_cukup ? 'fa-check-circle' : 'fa-exclamation-triangle'} me-1"></i>${pinjam.stok_cukup ? 'Stok cukup' : 'Stok kurang'} (${escapeHtml(pinjam.stok)})</div>
                            </a>
                        `).join('');
                    }

                    if (list) {
                        if (!data.items || data.items.length === 0) {
                            list.innerHTML = '<div class="p-3 text-center text-muted small"><i class="fas fa-check-circle text-success me-1"></i> Tidak ada pengajuan booking lab baru.</div>';
                        } else {
                            list.innerHTML = data.items.map(item => `
                                <a href="{{ route('reservasi.index') }}" class="dropdown-item py-2 px-3 border-bottom text-wrap">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <span class="fw-semibold small text-dark">${escapeHtml(item.pemohon)}</span>
                                        <small class="text-muted" style="font-size: 10px;">${escapeHtml(item.time_ago)}</small>
                                    </div>
                                    <div class="small text-secondary mt-1">
                                        Booking <span class="badge bg-info-subtle text-info">${escapeHtml(item.lokasi)}</span> — ${escapeHtml(item.judul)}
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        <i class="far fa-calendar-alt me-1"></i>${escapeHtml(item.tanggal)} &bull; ${escapeHtml(item.jam)}
                                    </div>
                                    ${item.alat ? `<div class="small text-secondary mt-1"><i class="fas fa-toolbox me-1"></i>${escapeHtml(item.alat)}</div>` : ''}
                                    ${item.stok_alat_cukup ? '' : '<div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-exclamation-triangle me-1"></i>Stok alat kurang</div>'}
                                    ${item.sudah_lewat
                                        ? '<div class="text-secondary fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-history me-1"></i>Waktu sudah lewat</div>'
                                        : item.has_conflict
                                        ? '<div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-exclamation-triangle me-1"></i>Bentrok dengan jadwal lain</div>'
                                        : '<div class="text-success fw-semibold mt-1" style="font-size: 11px;"><i class="fas fa-check-circle me-1"></i>Jadwal kosong</div>'}
                                </a>
                            `).join('');
                        }
                    }
                })
                .catch(() => {});
        }
        setInterval(refreshAdminReservasiNotif, 15000);
        @elseif(Auth::guard('guru')->check() || Auth::guard('siswa')->check())
        // Lonceng Guru & Siswa (setiap 30 detik). HTML dari server sudah di-escape oleh Blade.
        function setUserNotifCount(count) {
            const badge = document.getElementById('userNotifBadge');
            badge.textContent = count;
            badge.classList.toggle('d-none', count <= 0);
        }
        setInterval(() => {
            const bell = document.getElementById('userNotifBell');
            if (bell.getAttribute('aria-expanded') === 'true') return; // jangan ganti isi saat sedang dibaca
            fetch('{{ route('notifikasi.index') }}', { headers: { 'Accept': 'application/json' } })
                .then(res => res.ok ? res.json() : null)
                .then(data => {
                    if (!data) return;
                    setUserNotifCount(data.count);
                    document.getElementById('userNotifList').innerHTML = data.html;
                })
                .catch(() => {});
        }, 30000);
        document.getElementById('userNotifBell').addEventListener('shown.bs.dropdown', () => {
            if (document.getElementById('userNotifBadge').classList.contains('d-none')) return;
            fetch('{{ route('notifikasi.dibaca') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            }).then(res => { if (res.ok) setUserNotifCount(0); }).catch(() => {});
        });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>

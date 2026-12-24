<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\PeminjamanAlat;
use App\Models\ReservasiLab;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservasiLabController extends Controller
{
    /**
     * Admin: List all lab reservation requests.
     */
    public function adminIndex(Request $request)
    {
        $query = ReservasiLab::with(['guru', 'siswa', 'approver', 'jadwalPraktikum'])
            ->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'ditolak', 'dibatalkan')")
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservasis = $query->get()->map(function ($item) {
            $item->conflict_info = $item->status === 'menunggu'
                ? ReservasiLab::findScheduleConflict(
                    $item->lokasi,
                    $item->tanggal->format('Y-m-d'),
                    $item->waktu_mulai,
                    $item->waktu_selesai,
                    null,
                    $item->id,
                    false
                )
                : null;
            return $item;
        });

        $stats = [
            'total' => ReservasiLab::count(),
            'menunggu' => ReservasiLab::where('status', 'menunggu')->count(),
            'disetujui' => ReservasiLab::where('status', 'disetujui')->count(),
            'ditolak' => ReservasiLab::where('status', 'ditolak')->count(),
            'dibatalkan' => ReservasiLab::where('status', 'dibatalkan')->count(),
        ];

        return view('reservasi.admin_index', compact('reservasis', 'stats'));
    }

    /**
     * Admin: JSON endpoint for live topbar & sidebar notifications.
     */
    public function adminNotifications()
    {
        $pending = ReservasiLab::with(['guru', 'siswa'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        $totalPending = ReservasiLab::where('status', 'menunggu')->count();

        $items = $pending->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_reservasi,
                'pemohon' => $item->nama_pemohon,
                'role' => ucfirst($item->pemohon_type),
                'lokasi' => $item->lokasi,
                'judul' => $item->judul,
                'tanggal' => $item->tanggal->translatedFormat('d M Y'),
                'jam' => Carbon::parse($item->waktu_mulai)->format('H:i') . ' - ' . Carbon::parse($item->waktu_selesai)->format('H:i'),
                'time_ago' => $item->created_at ? $item->created_at->diffForHumans() : '',
                'has_conflict' => (bool) $item->bentrokJadwal(),
                'approve_url' => route('reservasi.approve', $item->id),
                'reject_url' => route('reservasi.reject', $item->id),
            ];
        });

        return response()->json([
            'count' => $totalPending,
            'items' => $items,
            'pinjam_count' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'pinjam_items' => PeminjamanAlat::with(['alat', 'siswa', 'guru'])
                ->where('status', 'menunggu')
                ->latest()
                ->take(5)
                ->get()
                ->map(fn($pinjam) => [
                    'nama' => $pinjam->nama_peminjam,
                    'alat' => $pinjam->alat->nama_alat ?? '-',
                    'jumlah' => $pinjam->jumlah_pinjam,
                    'tanggal' => $pinjam->tgl_pinjam->translatedFormat('d M Y') . ' - ' . $pinjam->tgl_kembali_rencana->translatedFormat('d M Y'),
                    'stok' => $pinjam->alat->stok_tersedia ?? 0,
                    'stok_cukup' => $pinjam->stokCukup(),
                    'time_ago' => $pinjam->created_at ? $pinjam->created_at->diffForHumans() : '',
                ]),
            'guru_count' => Guru::where('status_akun', 'menunggu')->count(),
            'guru_items' => Guru::where('status_akun', 'menunggu')->latest()->take(5)->get()->map(fn($guru) => [
                'nama' => $guru->nama,
                'no_induk' => $guru->no_induk,
                'status' => $guru->status,
                'time_ago' => $guru->created_at ? $guru->created_at->diffForHumans() : '',
            ]),
        ]);
    }

    /**
     * Admin: Approve booking and automatically insert into JadwalPraktikum.
     */
    public function approve(Request $request, $id)
    {
        $reservasi = ReservasiLab::findOrFail($id);

        if ($reservasi->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan reservasi ini sudah diproses sebelumnya.');
        }

        $conflict = ReservasiLab::findScheduleConflict(
            $reservasi->lokasi,
            $reservasi->tanggal->format('Y-m-d'),
            $reservasi->waktu_mulai,
            $reservasi->waktu_selesai,
            null,
            $reservasi->id,
            false
        );

        if ($conflict) {
            return back()->with('error', 'Gagal menyetujui: ' . ReservasiLab::formatConflictMessage($conflict, $reservasi->tanggal->format('Y-m-d')));
        }

        DB::transaction(function () use ($reservasi, $request) {
            $keteranganPemohon = 'Reservasi oleh ' . $reservasi->nama_pemohon . ' (' . ucfirst($reservasi->pemohon_type) . ')';
            $deskripsi = $reservasi->keperluan
                ? $reservasi->keperluan . ' — ' . $keteranganPemohon
                : $keteranganPemohon;

            $jadwal = JadwalPraktikum::create([
                'guru_id' => $reservasi->guru_id,
                'judul' => $reservasi->judul,
                'lokasi' => $reservasi->lokasi,
                'tanggal' => $reservasi->tanggal->format('Y-m-d'),
                'waktu_mulai' => $reservasi->waktu_mulai,
                'waktu_selesai' => $reservasi->waktu_selesai,
                'deskripsi' => $deskripsi,
            ]);

            $reservasi->update([
                'status' => 'disetujui',
                'user_id' => Auth::id(),
                'jadwal_praktikum_id' => $jadwal->id,
                'catatan_admin' => $request->catatan_admin ?? 'Reservasi disetujui dan telah ditambahkan ke jadwal lab.',
            ]);

            ActivityLog::log(
                'admin',
                Auth::user()->name ?? 'Admin',
                'Approve Reservasi Lab',
                "Menyetujui booking {$reservasi->kode_reservasi} ({$reservasi->lokasi}) oleh {$reservasi->nama_pemohon}"
            );
        });

        return back()->with('success', "Reservasi {$reservasi->kode_reservasi} disetujui dan otomatis masuk ke Data Jadwal Praktikum.");
    }

    /**
     * Admin: Reject booking request.
     */
    public function reject(Request $request, $id)
    {
        $reservasi = ReservasiLab::findOrFail($id);

        if ($reservasi->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan reservasi ini sudah diproses sebelumnya.');
        }

        $reservasi->update([
            'status' => 'ditolak',
            'user_id' => Auth::id(),
            'catatan_admin' => $request->catatan_admin ?: 'Mohon maaf, pengajuan reservasi lab belum dapat disetujui.',
        ]);

        ActivityLog::log(
            'admin',
            Auth::user()->name ?? 'Admin',
            'Tolak Reservasi Lab',
            "Menolak booking {$reservasi->kode_reservasi} ({$reservasi->lokasi}) oleh {$reservasi->nama_pemohon}"
        );

        return back()->with('success', "Reservasi {$reservasi->kode_reservasi} telah ditolak.");
    }

    /**
     * Guru / Siswa: List own lab reservation requests.
     */
    public function userIndex()
    {
        $isGuru = Auth::guard('guru')->check();
        $user = $isGuru ? Auth::guard('guru')->user() : Auth::guard('siswa')->user();

        $reservasis = ReservasiLab::with('jadwalPraktikum')
            ->when($isGuru, fn($q) => $q->where('pemohon_type', 'guru')->where('guru_id', $user->id))
            ->when(!$isGuru, fn($q) => $q->where('pemohon_type', 'siswa')->where('siswa_id', $user->id))
            ->latest()
            ->get();

        $routePrefix = $isGuru ? 'guru' : 'siswa';
        return view('reservasi.user_index', compact('reservasis', 'routePrefix'));
    }

    /**
     * Guru / Siswa: Show booking creation form.
     */
    public function create()
    {
        $isGuru = Auth::guard('guru')->check();
        $routePrefix = $isGuru ? 'guru' : 'siswa';
        $labOptions = JadwalPraktikumController::LAB_OPTIONS;

        return view('reservasi.create', compact('routePrefix', 'labOptions'));
    }

    /**
     * Guru / Siswa: Store new lab booking with strict per-lab time conflict validation.
     */
    public function store(Request $request)
    {
        $isGuru = Auth::guard('guru')->check();
        $user = $isGuru ? Auth::guard('guru')->user() : Auth::guard('siswa')->user();
        $routePrefix = $isGuru ? 'guru' : 'siswa';

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|in:' . implode(',', array_keys(JadwalPraktikumController::LAB_OPTIONS)),
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'keperluan' => 'nullable|string|max:1000',
        ], [
            'tanggal.after_or_equal' => 'Tanggal booking minimal hari ini.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
        ]);

        // Tanggal hari ini lolos validasi di atas, jadi jamnya dicek terpisah
        if (Carbon::parse($validated['tanggal'])->setTimeFromTimeString($validated['waktu_mulai'])->lte(now())) {
            $msg = 'Waktu mulai sudah lewat. Silakan pilih jam setelah ' . now()->format('H:i') . ' WIB.';
            return back()
                ->withErrors(['waktu_mulai' => $msg])
                ->with('error', $msg)
                ->withInput();
        }

        // Prevent booking an already occupied hour on the same lab & date
        $conflict = ReservasiLab::findScheduleConflict(
            $validated['lokasi'],
            $validated['tanggal'],
            $validated['waktu_mulai'],
            $validated['waktu_selesai']
        );

        if ($conflict) {
            $msg = ReservasiLab::formatConflictMessage($conflict, $validated['tanggal']);
            return back()
                ->withErrors(['waktu_mulai' => $msg])
                ->with('error', $msg)
                ->withInput();
        }

        $kode = 'RSV-' . Carbon::now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $reservasi = ReservasiLab::create([
            'kode_reservasi' => $kode,
            'pemohon_type' => $isGuru ? 'guru' : 'siswa',
            'guru_id' => $isGuru ? $user->id : null,
            'siswa_id' => !$isGuru ? $user->id : null,
            'judul' => $validated['judul'],
            'lokasi' => $validated['lokasi'],
            'tanggal' => $validated['tanggal'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'keperluan' => $validated['keperluan'] ?? null,
            'status' => 'menunggu',
        ]);

        ActivityLog::log(
            $isGuru ? 'guru' : 'siswa',
            $user->nama ?? 'Pengguna',
            'Ajukan Booking Lab',
            "Mengajukan booking {$reservasi->lokasi} pada {$validated['tanggal']} ({$validated['waktu_mulai']} - {$validated['waktu_selesai']})"
        );

        return redirect()
            ->route($routePrefix . '.reservasi.index')
            ->with('success', "Pengajuan booking {$kode} berhasil dikirim dan menunggu persetujuan Admin.");
    }

    /**
     * Shared JSON: Check occupied hours for a specific lab & date.
     */
    public function checkAvailability(Request $request)
    {
        $lokasi = $request->query('lokasi');
        $tanggal = $request->query('tanggal');

        if (!$lokasi || !$tanggal) {
            return response()->json(['slots' => []]);
        }

        $jadwals = JadwalPraktikum::where('lokasi', $lokasi)
            ->whereDate('tanggal', $tanggal)
            ->orderBy('waktu_mulai')
            ->get()
            ->map(fn($j) => [
                'judul' => $j->judul,
                'waktu_mulai' => Carbon::parse($j->waktu_mulai)->format('H:i'),
                'waktu_selesai' => Carbon::parse($j->waktu_selesai)->format('H:i'),
                'sumber' => 'Jadwal Resmi',
            ]);

        $pendings = ReservasiLab::where('lokasi', $lokasi)
            ->whereDate('tanggal', $tanggal)
            ->where('status', 'menunggu')
            ->orderBy('waktu_mulai')
            ->get()
            ->map(fn($r) => [
                'judul' => $r->judul,
                'waktu_mulai' => Carbon::parse($r->waktu_mulai)->format('H:i'),
                'waktu_selesai' => Carbon::parse($r->waktu_selesai)->format('H:i'),
                'sumber' => 'Booking Menunggu',
            ]);

        $slots = $jadwals->concat($pendings)->sortBy('waktu_mulai')->values();

        return response()->json(['slots' => $slots]);
    }
}

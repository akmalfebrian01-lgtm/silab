<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\PresensiPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Admin mengelola semua presensi; guru hanya presensi pada jadwal yang diampunya.
 */
class PresensiPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = JadwalPraktikum::yangDikelola()->with('kelas')->latest('tanggal')->latest('waktu_mulai')->get();

        // Tanpa pilihan, buka praktikum terakhir yang sudah berjalan
        $selectedJadwal = $request->filled('jadwal_id')
            ? JadwalPraktikum::yangDikelola()->findOrFail($request->jadwal_id)
            : ($jadwals->first(fn($j) => $j->tanggal->lte(today())) ?? $jadwals->first());

        $presensis = $selectedJadwal
            ? $selectedJadwal->presensiPraktikums()->with('siswa')->orderBy('tanggal', 'desc')->get()
            : collect();

        return view('presensi.index', compact('jadwals', 'selectedJadwal', 'presensis'));
    }

    public function create(Request $request)
    {
        $jadwal = JadwalPraktikum::yangDikelola()->with('kelas')->findOrFail($request->jadwal_id);
        $siswas = $jadwal->pesertaSiswa()->orderBy('nama')->get();
        $tersimpan = $jadwal->presensiPraktikums()->whereDate('tanggal', $this->tanggalPresensi($jadwal))->get()->keyBy('siswa_id');

        // Satu kelas biasanya hadir semua. Tanpa kelas, siswa yang ikut harus dipilih satu per satu.
        $statusAwal = $jadwal->kelas && $tersimpan->isEmpty() ? 'Hadir' : null;

        return view('presensi.form', compact('jadwal', 'siswas', 'tersimpan', 'statusAwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_praktikum_id' => 'required|integer',
            'presensi' => 'required|array',
            'presensi.*.status' => 'nullable|in:Hadir,Izin,Sakit,Alpa',
            'presensi.*.catatan' => 'nullable|string|max:500',
        ]);

        $jadwal = JadwalPraktikum::yangDikelola()->with('kelas')->findOrFail($request->jadwal_praktikum_id);
        $peserta = $jadwal->pesertaSiswa()->whereKey(array_keys($request->presensi))->pluck('id');
        $tanggal = $this->tanggalPresensi($jadwal);

        DB::transaction(function () use ($request, $jadwal, $peserta, $tanggal) {
            foreach ($peserta as $siswaId) {
                $isi = $request->presensi[$siswaId];

                // Siswa yang statusnya tidak dipilih tidak ikut dicatat
                if (empty($isi['status'])) {
                    continue;
                }

                $presensi = $jadwal->presensiPraktikums()->where('siswa_id', $siswaId)->whereDate('tanggal', $tanggal)->first()
                    ?? new PresensiPraktikum(['jadwal_praktikum_id' => $jadwal->id, 'siswa_id' => $siswaId, 'tanggal' => $tanggal]);

                $presensi->fill([
                    'guru_id' => $jadwal->guru_id,
                    'status' => $isi['status'],
                    'catatan' => $isi['catatan'] ?? null,
                ])->save();
            }
        });

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';

        return redirect()->route($rolePrefix . 'presensi.index', ['jadwal_id' => $jadwal->id])
            ->with('success', 'Presensi kehadiran praktikum berhasil disimpan.');
    }

    /**
     * Presensi mengikuti tanggal jadwal, kecuali sudah pernah dicatat sebelum jadwalnya dipindah.
     */
    private function tanggalPresensi(JadwalPraktikum $jadwal): string
    {
        return ($jadwal->presensiPraktikums()->latest('tanggal')->first() ?? $jadwal)->tanggal->toDateString();
    }
}

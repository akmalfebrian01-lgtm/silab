<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\PresensiPraktikum;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = JadwalPraktikum::latest()->get();
        $selectedJadwalId = $request->get('jadwal_id', $jadwals->first()?->id);

        $presensis = [];
        $selectedJadwal = null;

        if ($selectedJadwalId) {
            $selectedJadwal = JadwalPraktikum::find($selectedJadwalId);
            $presensis = PresensiPraktikum::with('siswa')
                ->where('jadwal_praktikum_id', $selectedJadwalId)
                ->orderBy('tanggal', 'desc')
                ->get();
        }

        return view('presensi.index', compact('jadwals', 'selectedJadwal', 'presensis'));
    }

    public function create(Request $request)
    {
        $jadwalId = $request->get('jadwal_id');
        $jadwal = JadwalPraktikum::findOrFail($jadwalId);
        $siswas = Siswa::orderBy('nama')->get();

        return view('presensi.form', compact('jadwal', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_praktikum_id' => 'required|exists:jadwal_praktikums,id',
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
        ]);

        $guruId = Auth::guard('guru')->check() ? Auth::guard('guru')->id() : null;

        foreach ($request->presensi as $siswaId => $data) {
            PresensiPraktikum::updateOrCreate(
                [
                    'jadwal_praktikum_id' => $request->jadwal_praktikum_id,
                    'siswa_id' => $siswaId,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'guru_id' => $guruId,
                    'status' => $data['status'] ?? 'Hadir',
                    'catatan' => $data['catatan'] ?? null,
                ]
            );
        }

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';
        return redirect()->route($rolePrefix . 'presensi.index', ['jadwal_id' => $request->jadwal_praktikum_id])
            ->with('success', 'Presensi kehadiran praktikum berhasil disimpan.');
    }
}

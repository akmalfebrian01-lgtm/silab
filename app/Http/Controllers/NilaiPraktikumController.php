<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\MataPelajaran;
use App\Models\NilaiPraktikum;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Admin mengelola semua nilai; guru hanya nilai pada jadwal yang diampunya.
 */
class NilaiPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $query = NilaiPraktikum::yangDikelola()->with(['siswa', 'guru', 'mapel', 'jadwal'])->latest();

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        $nilais = $query->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();

        // Statistics
        $stats = [
            'total_dinilai' => NilaiPraktikum::yangDikelola()->count(),
            'rata_rata' => round(NilaiPraktikum::yangDikelola()->avg('nilai_akhir') ?? 0, 1),
            'predikat_a' => NilaiPraktikum::yangDikelola()->where('predikat', 'A')->count(),
            'predikat_b' => NilaiPraktikum::yangDikelola()->where('predikat', 'B')->count(),
        ];

        return view('nilai.index', compact('nilais', 'mapels', 'stats'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        $jadwals = JadwalPraktikum::yangDikelola()->with('kelas')->latest('tanggal')->get();

        return view('nilai.create', compact('siswas', 'mapels', 'jadwals'));
    }

    public function store(Request $request)
    {
        $isGuru = Auth::guard('guru')->check();
        $jadwalAda = Rule::exists('jadwal_praktikums', 'id');
        if ($isGuru) {
            $jadwalAda->where('guru_id', Auth::guard('guru')->id());
        }

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajarans,id',
            'jadwal_praktikum_id' => [$isGuru ? 'required' : 'nullable', $jadwalAda],
            'topik_praktikum' => 'required|string|max:200',
            'nilai_pretest' => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'nilai_laporan' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $jadwal = JadwalPraktikum::find($request->jadwal_praktikum_id);

        if ($jadwal && !$jadwal->pesertaSiswa()->whereKey($request->siswa_id)->exists()) {
            throw ValidationException::withMessages(['siswa_id' => "Siswa ini bukan dari kelas {$jadwal->kelas->nama_kelas}."]);
        }

        $mapelId = $request->mata_pelajaran_id ?? $jadwal?->mata_pelajaran_id;
        $guruId = $isGuru
            ? Auth::guard('guru')->id()
            : ($jadwal?->guru_id ?? MataPelajaran::find($mapelId)?->guru_id);

        $nilaiAkhir = NilaiPraktikum::hitungNilaiAkhir(
            $request->nilai_pretest,
            $request->nilai_keterampilan,
            $request->nilai_laporan
        );

        $predikat = NilaiPraktikum::tentukanPredikat($nilaiAkhir);

        $nilai = NilaiPraktikum::create([
            'siswa_id' => $request->siswa_id,
            'guru_id' => $guruId,
            'mata_pelajaran_id' => $mapelId,
            'jadwal_praktikum_id' => $request->jadwal_praktikum_id,
            'topik_praktikum' => $request->topik_praktikum,
            'nilai_pretest' => $request->nilai_pretest,
            'nilai_keterampilan' => $request->nilai_keterampilan,
            'nilai_laporan' => $request->nilai_laporan,
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $predikat,
            'status_laporan' => 'selesai',
            'catatan' => $request->catatan,
        ]);

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';
        $userName = Auth::guard('guru')->user()->nama ?? (Auth::user()->name ?? 'Guru');
        \App\Models\ActivityLog::log(Auth::guard('guru')->check() ? 'guru' : 'admin', $userName, 'Input Nilai Praktikum', "Menginputkan nilai praktikum topik {$nilai->topik_praktikum} untuk siswa ID: {$request->siswa_id}", Auth::id());

        return redirect()->route($rolePrefix . 'nilai.index')->with('success', "Nilai praktikum berhasil disimpan. Nilai Akhir: {$nilaiAkhir} (Predikat: {$predikat})");
    }

    public function show($id)
    {
        $nilai = NilaiPraktikum::yangDikelola()->with(['siswa', 'guru', 'mapel', 'jadwal'])->findOrFail($id);
        return view('nilai.show', compact('nilai'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_pretest' => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'nilai_laporan' => 'required|numeric|min:0|max:100',
            'status_laporan' => 'required|in:belum_mengumpulkan,menunggu_koreksi,perlu_revisi,selesai',
            'feedback_guru' => 'nullable|string|max:1000',
            'catatan' => 'nullable|string|max:500',
        ]);

        $nilai = NilaiPraktikum::yangDikelola()->findOrFail($id);

        $nilaiAkhir = NilaiPraktikum::hitungNilaiAkhir(
            $request->nilai_pretest,
            $request->nilai_keterampilan,
            $request->nilai_laporan
        );

        $predikat = NilaiPraktikum::tentukanPredikat($nilaiAkhir);

        $nilai->update([
            'nilai_pretest' => $request->nilai_pretest,
            'nilai_keterampilan' => $request->nilai_keterampilan,
            'nilai_laporan' => $request->nilai_laporan,
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $predikat,
            'status_laporan' => $request->status_laporan,
            'feedback_guru' => $request->feedback_guru,
            'catatan' => $request->catatan,
        ]);

        $userName = Auth::guard('guru')->user()->nama ?? (Auth::user()->name ?? 'Guru');
        \App\Models\ActivityLog::log(Auth::guard('guru')->check() ? 'guru' : 'admin', $userName, 'Koreksi Nilai & Laporan', "Memperbarui nilai & review laporan topik {$nilai->topik_praktikum}", Auth::id());

        return back()->with('success', "Nilai & status laporan berhasil diperbarui. Nilai Akhir: {$nilaiAkhir} ({$predikat})");
    }

    public function destroy($id)
    {
        $nilai = NilaiPraktikum::yangDikelola()->findOrFail($id);
        $nilai->delete();

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';
        return redirect()->route($rolePrefix . 'nilai.index')->with('success', 'Data nilai praktikum berhasil dihapus.');
    }
}

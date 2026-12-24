<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalPraktikumController extends Controller
{
    public const LAB_OPTIONS = [
        'Laboratorium Fisika' => 'Lab Fisika',
        'Laboratorium Kimia' => 'Lab Kimia',
        'Laboratorium Biologi' => 'Lab Biologi',
    ];

    public function index()
    {
        $jadwals = JadwalPraktikum::with('guru')->latest()->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $labOptions = self::LAB_OPTIONS;
        $gurus = Guru::where('status_akun', 'disetujui')->orderBy('nama')->get();
        return view('jadwal.create', compact('labOptions', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|in:' . implode(',', array_keys(self::LAB_OPTIONS)),
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'deskripsi' => 'nullable|string',
            'guru_id' => 'nullable|integer|exists:guru,id',
        ], [
            'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
        ]);

        $conflict = ReservasiLab::findScheduleConflict(
            $validated['lokasi'],
            $validated['tanggal'],
            $validated['waktu_mulai'],
            $validated['waktu_selesai']
        );

        if ($conflict) {
            $msg = ReservasiLab::formatConflictMessage($conflict, $validated['tanggal']);
            return back()->withErrors(['waktu_mulai' => $msg])->with('error', $msg)->withInput();
        }

        JadwalPraktikum::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil ditambahkan.');
    }

    public function edit(JadwalPraktikum $jadwal)
    {
        $labOptions = self::LAB_OPTIONS;
        $gurus = Guru::where('status_akun', 'disetujui')->orderBy('nama')->get();
        return view('jadwal.edit', compact('jadwal', 'labOptions', 'gurus'));
    }

    public function update(Request $request, JadwalPraktikum $jadwal)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|in:' . implode(',', array_keys(self::LAB_OPTIONS)),
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'deskripsi' => 'nullable|string',
            'guru_id' => 'nullable|integer|exists:guru,id',
        ], [
            'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
        ]);

        $conflict = ReservasiLab::findScheduleConflict(
            $validated['lokasi'],
            $validated['tanggal'],
            $validated['waktu_mulai'],
            $validated['waktu_selesai'],
            $jadwal->id
        );

        if ($conflict) {
            $msg = ReservasiLab::formatConflictMessage($conflict, $validated['tanggal']);
            return back()->withErrors(['waktu_mulai' => $msg])->with('error', $msg)->withInput();
        }

        // Satu transaksi dengan sinkronisasi reservasi_labs di model
        DB::transaction(fn() => $jadwal->update($validated));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil diperbarui.');
    }

    public function destroy(JadwalPraktikum $jadwal)
    {
        DB::transaction(fn() => $jadwal->delete());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil dihapus.');
    }
}

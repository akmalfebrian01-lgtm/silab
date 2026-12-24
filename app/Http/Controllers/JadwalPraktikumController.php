<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use Illuminate\Http\Request;

class JadwalPraktikumController extends Controller
{
    public const LAB_OPTIONS = [
        'Laboratorium Fisika' => 'Lab Fisika',
        'Laboratorium Kimia' => 'Lab Kimia',
        'Laboratorium Biologi' => 'Lab Biologi',
    ];

    public function index()
    {
        $jadwals = JadwalPraktikum::latest()->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $labOptions = self::LAB_OPTIONS;
        return view('jadwal.create', compact('labOptions'));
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

        if (auth('guru')->check()) {
            $validated['guru_id'] = auth('guru')->id();
        }

        JadwalPraktikum::create($validated);

        $redirectRoute = auth('guru')->check() ? 'guru.jadwal.index' : 'jadwal.index';
        return redirect()->route($redirectRoute)->with('success', 'Jadwal Praktikum berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(JadwalPraktikum $jadwal)
    {
        $labOptions = self::LAB_OPTIONS;
        return view('jadwal.edit', compact('jadwal', 'labOptions'));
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

        $jadwal->update($validated);

        $redirectRoute = auth('guru')->check() ? 'guru.jadwal.index' : 'jadwal.index';
        return redirect()->route($redirectRoute)->with('success', 'Jadwal Praktikum berhasil diperbarui.');
    }

    public function destroy(JadwalPraktikum $jadwal)
    {
        $jadwal->delete();
        $redirectRoute = auth('guru')->check() ? 'guru.jadwal.index' : 'jadwal.index';
        return redirect()->route($redirectRoute)->with('success', 'Jadwal Praktikum berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use Illuminate\Http\Request;

class JadwalPraktikumController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPraktikum::latest()->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'deskripsi' => 'nullable|string',
        ]);

        JadwalPraktikum::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(JadwalPraktikum $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalPraktikum $jadwal)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'deskripsi' => 'nullable|string',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil diperbarui.');
    }

    public function destroy(JadwalPraktikum $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal Praktikum berhasil dihapus.');
    }
}

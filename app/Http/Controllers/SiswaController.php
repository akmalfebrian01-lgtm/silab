<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;

use Illuminate\Support\Facades\File;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::latest()->get();
        return view('siswa.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create', ['kelases' => Kelas::urut()->pluck('nama_kelas')]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiswaRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/siswa'), $filename);
            $validated['foto'] = $filename;
        }

        Siswa::create($validated);

        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', ['siswa' => $siswa, 'kelases' => Kelas::urut()->pluck('nama_kelas')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiswaRequest $request, Siswa $siswa)
    {
        $validated = $request->validated();

        if ($request->filled('password')) {
            $validated['password'] = $request->password;
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($siswa->foto && File::exists(public_path('uploads/siswa/' . $siswa->foto))) {
                File::delete(public_path('uploads/siswa/' . $siswa->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/siswa'), $filename);
            $validated['foto'] = $filename;
        }

        $siswa->update($validated);

        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($siswa) {
                if ($siswa->foto && File::exists(public_path('uploads/siswa/' . $siswa->foto))) {
                    File::delete(public_path('uploads/siswa/' . $siswa->foto));
                }

                $siswa->delete();
            });

            return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('siswa.index')->with('error', 'Gagal menghapus data siswa: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Guru;
use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gurus = Guru::orderByRaw("status_akun = 'menunggu' desc")->latest()->get();
        return view('guru.index', compact('gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGuruRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/guru'), $filename);
            $validated['foto'] = $filename;
        }

        Guru::create($validated);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        return view('guru.show', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGuruRequest $request, Guru $guru)
    {
        $validated = $request->validated();

        if ($request->filled('password')) {
            $validated['password'] = $request->password;
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($guru->foto && File::exists(public_path('uploads/guru/' . $guru->foto))) {
                File::delete(public_path('uploads/guru/' . $guru->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/guru'), $filename);
            $validated['foto'] = $filename;
        }

        $guru->update($validated);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil diperbarui.');
    }

    /**
     * Setujui akun guru hasil pendaftaran mandiri agar bisa login.
     */
    public function approve(Guru $guru)
    {
        if (!$guru->menungguPersetujuan()) {
            return back()->with('error', 'Akun guru ini sudah disetujui sebelumnya.');
        }

        $guru->update(['status_akun' => 'disetujui']);

        ActivityLog::log(
            'admin',
            Auth::user()->name ?? 'Admin',
            'Approve Akun Guru',
            "Menyetujui akun guru {$guru->nama} ({$guru->no_induk})"
        );

        return back()->with('success', "Akun guru {$guru->nama} disetujui dan sudah bisa login.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        if ($guru->foto && File::exists(public_path('uploads/guru/' . $guru->foto))) {
            File::delete(public_path('uploads/guru/' . $guru->foto));
        }

        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil dihapus.');
    }
}

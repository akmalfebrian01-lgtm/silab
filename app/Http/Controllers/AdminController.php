<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Kelola akun admin lain. Akun sendiri diubah lewat Profil Saya (butuh password lama).
 */
class AdminController extends Controller
{
    public function index()
    {
        $admins = User::orderBy('name')->get();

        return view('admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.form', ['admin' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::aturanAkun() + ['password' => 'required|string|min:8|confirmed']);

        $admin = User::create($data + ['role' => 'admin']);
        $this->catat('Tambah Admin', "Menambahkan admin {$admin->name}");

        return redirect()->route('admin.index')->with('success', "Admin {$admin->name} berhasil ditambahkan.");
    }

    public function edit(User $admin)
    {
        if ($admin->is(Auth::guard('web')->user())) {
            return redirect()->route('profil.edit');
        }

        return view('admin.form', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        if ($admin->is(Auth::guard('web')->user())) {
            return redirect()->route('profil.edit')->with('error', 'Ubah akun Anda sendiri lewat Profil Saya.');
        }

        $data = $request->validate(self::aturanAkun($admin) + ['password' => 'nullable|string|min:8|confirmed']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);
        $this->catat('Ubah Admin', "Mengubah data admin {$admin->name}");

        return redirect()->route('admin.index')->with('success', "Data admin {$admin->name} berhasil diperbarui.");
    }

    public function destroy(User $admin)
    {
        // Akun sendiri tidak bisa dihapus, jadi selalu tersisa minimal satu admin
        if ($admin->is(Auth::guard('web')->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $admin->delete();
        $this->catat('Hapus Admin', "Menghapus admin {$admin->name}");

        return redirect()->route('admin.index')->with('success', "Admin {$admin->name} berhasil dihapus.");
    }

    /**
     * Nama dan email sama-sama bisa dipakai login, jadi keduanya harus unik.
     */
    public static function aturanAkun(?User $admin = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('users', 'name')->ignore($admin?->id),
                Rule::unique('users', 'email')->ignore($admin?->id),
            ],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin?->id)],
        ];
    }

    private function catat(string $aksi, string $deskripsi): void
    {
        ActivityLog::log('admin', Auth::guard('web')->user()->name, $aksi, $deskripsi);
    }
}

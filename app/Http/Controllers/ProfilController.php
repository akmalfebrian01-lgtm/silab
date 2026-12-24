<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Setiap pengguna mengubah akunnya sendiri. Identitas guru/siswa (nama, NIP, NIS, kelas)
 * tetap hanya bisa diubah admin.
 */
class ProfilController extends Controller
{
    public function edit()
    {
        $guard = $this->guard();

        return view('profil.edit', ['guard' => $guard, 'user' => Auth::guard($guard)->user()]);
    }

    public function update(Request $request)
    {
        $guard = $this->guard();
        $user = Auth::guard($guard)->user();

        $aturan = $guard === 'web'
            ? AdminController::aturanAkun($user)
            : ['telepon' => 'required|string|max:20'];

        $data = $request->validate($aturan + [
            'password_lama' => ['nullable', 'required_with:password', "current_password:{$guard}"],
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'password_lama.required_with' => 'Masukkan password lama untuk mengganti password.',
            'password_lama.current_password' => 'Password lama salah.',
        ]);

        unset($data['password_lama']);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $request->session()->regenerate();

        return redirect()->route('profil.edit')->with('success', isset($data['password'])
            ? 'Profil dan password berhasil diperbarui.'
            : 'Profil berhasil diperbarui.');
    }

    /** Urutannya sama dengan nama yang tampil di topbar. */
    private function guard(): string
    {
        foreach (['guru', 'siswa'] as $guard) {
            if (Auth::guard($guard)->check()) {
                return $guard;
            }
        }

        return 'web';
    }
}

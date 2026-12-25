<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    private const MAKS_GAGAL_LOGIN = 5;

    private const DETIK_TUNGGU_LOGIN = 60;

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Redirect to dashboard if already logged in
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Dihitung per akun dan alamat IP, supaya komputer lab yang dipakai bersama tidak ikut terkunci
        $kunciGagal = 'login:' . Str::lower($request->login_id) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunciGagal, self::MAKS_GAGAL_LOGIN)) {
            return back()->withErrors([
                'login_id' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($kunciGagal)]),
            ])->onlyInput('login_id');
        }

        $remember = $request->boolean('remember');

        $login_id = $request->login_id;
        $password = $request->password;

        // 1. Coba login sebagai Admin (email atau name)
        $admin = \App\Models\User::where('email', $login_id)->orWhere('name', $login_id)->first();
        if ($admin) {
            $field = ($admin->email === $login_id) ? 'email' : 'name';
            if (Auth::guard('web')->attempt([$field => $login_id, 'password' => $password], $remember)) {
                RateLimiter::clear($kunciGagal);
                $request->session()->regenerate();
                return redirect()->route('dashboard')->with('success', 'Selamat datang kembali Admin!');
            }
        }

        // 2. Coba login sebagai Guru (username atau no_induk / NIP)
        $guru = \App\Models\Guru::where('username', $login_id)
            ->orWhere('no_induk', $login_id)
            ->first();
        if ($guru) {
            if ($guru->menungguPersetujuan()) {
                // Status akun hanya diberitahukan kalau password-nya benar
                if (Hash::check($password, $guru->password)) {
                    return back()->withErrors([
                        'login_id' => 'Akun guru Anda masih menunggu persetujuan Admin.',
                    ])->onlyInput('login_id');
                }
            } elseif (Auth::guard('guru')->attempt(['username' => $guru->username, 'password' => $password], $remember)) {
                RateLimiter::clear($kunciGagal);
                $request->session()->regenerate();
                return redirect()->route('guru.dashboard')->with('success', 'Selamat datang kembali ' . $guru->nama . '!');
            }
        }

        // 3. Coba login sebagai Siswa (username atau nis)
        $siswa = \App\Models\Siswa::where('username', $login_id)
            ->orWhere('nis', $login_id)
            ->first();
        if ($siswa) {
            if (Auth::guard('siswa')->attempt(['username' => $siswa->username, 'password' => $password], $remember)) {
                RateLimiter::clear($kunciGagal);
                $request->session()->regenerate();
                return redirect()->route('siswa.dashboard')->with('success', 'Selamat datang kembali ' . $siswa->nama . '!');
            }
        }

        RateLimiter::hit($kunciGagal, self::DETIK_TUNGGU_LOGIN);

        return back()->withErrors([
            'login_id' => 'Username/NIP/NIS atau Password yang Anda masukkan salah.',
        ])->onlyInput('login_id');
    }

    /**
     * Handle the logout request.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        } elseif (Auth::guard('guru')->check()) {
            Auth::guard('guru')->logout();
        } elseif (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register', ['kelases' => \App\Models\Kelas::urut()->pluck('nama_kelas')]);
    }

    /**
     * Handle the registration request.
     */
    public function register(Request $request)
    {
        $rules = [
            'role' => 'required|in:guru,siswa',
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'telepon' => 'required|string|max:20',
        ];

        if ($request->role === 'guru') {
            $rules['username'] .= '|unique:guru';
            $rules['no_induk'] = 'required|string|max:50|unique:guru';
            $rules['status'] = 'required|in:PNS,Honorer,Kontrak';
        } else {
            $rules['username'] .= '|unique:siswas';
            $rules['nis'] = 'required|string|max:50|unique:siswas';
            $rules['kelas'] = 'required|string|exists:kelas,nama_kelas';
        }

        $request->validate($rules);

        if ($request->role === 'guru') {
            \App\Models\Guru::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => $request->password,
                'no_induk' => $request->no_induk,
                'status' => $request->status,
                'status_akun' => 'menunggu',
                'gender' => $request->gender,
                'telepon' => $request->telepon,
            ]);

            return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Akun guru Anda menunggu persetujuan Admin sebelum bisa digunakan untuk login.');
        } else {
            $siswa = \App\Models\Siswa::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => $request->password,
                'nis' => $request->nis,
                'kelas' => $request->kelas,
                'gender' => $request->gender,
                'telepon' => $request->telepon,
            ]);

            Auth::guard('siswa')->login($siswa);
            return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang Siswa.');
        }
    }
}

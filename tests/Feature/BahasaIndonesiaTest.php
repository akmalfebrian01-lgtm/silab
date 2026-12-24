<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\PeminjamanAlat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BahasaIndonesiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanggal_dan_waktu_relatif_berbahasa_indonesia(): void
    {
        $this->assertSame('Selasa, 29 Desember 2026', Carbon::parse('2026-12-29')->translatedFormat('l, d F Y'));
        $this->assertStringContainsString('yang lalu', now()->subMinutes(5)->diffForHumans());

        $siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);
        $alat = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Buret', 'jumlah' => 5, 'kondisi' => 'Bagus']);
        PeminjamanAlat::create([
            'kode_peminjaman' => 'P1', 'alat_id' => $alat->id, 'peminjam_type' => 'siswa', 'siswa_id' => $siswa->id,
            'jumlah_pinjam' => 1, 'tgl_pinjam' => '2026-08-17', 'tgl_kembali_rencana' => '2026-12-29',
            'status' => 'dikembalikan', 'keperluan' => '-',
        ]);

        $this->actingAs($siswa, 'siswa')->get(route('siswa.peminjaman.index'))->assertOk()
            ->assertSee('17 Agt 2026')->assertSee('29 Des 2026');
    }

    public function test_pesan_error_form_berbahasa_indonesia(): void
    {
        $this->post('/register', ['role' => 'siswa', 'password' => 'abc'])->assertSessionHasErrors([
            'nama' => 'Nama wajib diisi.',
            'nis' => 'NIS wajib diisi.',
        ]);
        $this->assertContains('Password minimal 8 karakter.', session('errors')->get('password'));
    }

    public function test_semua_pesan_validasi_laravel_sudah_diterjemahkan(): void
    {
        $asli = Arr::except(require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php'), ['custom', 'attributes']);
        $indonesia = require lang_path('id/validation.php');

        $this->assertSame([], array_values(array_diff(array_keys(Arr::dot($asli)), array_keys(Arr::dot($indonesia)))));
    }
}

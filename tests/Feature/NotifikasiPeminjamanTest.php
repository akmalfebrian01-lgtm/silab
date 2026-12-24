<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\PeminjamanAlat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_lonceng_admin_menampilkan_peminjaman_menunggu_dan_stoknya(): void
    {
        $siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);
        $alat = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Mikroskop', 'jumlah' => 3, 'kondisi' => 'Bagus']);

        $this->actingAs($siswa, 'siswa')->post(route('siswa.peminjaman.store'), [
            'alat_id' => $alat->id,
            'jumlah_pinjam' => 2,
            'tgl_pinjam' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'keperluan' => 'Praktikum',
        ])->assertSessionHasNoErrors();
        $this->post('/logout');

        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson(route('admin.notifikasi.reservasi'))
            ->assertJson(['count' => 0, 'pinjam_count' => 1])
            ->assertJsonPath('pinjam_items.0.alat', 'Mikroskop')
            ->assertJsonPath('pinjam_items.0.stok_cukup', true);
        $this->get(route('jadwal.create'))->assertOk()
            ->assertSee('<div id="adminNotifPinjam" class="">', false)
            ->assertSee('1 Baru')
            ->assertSee('Stok cukup (3)');

        // Dua unit dipinjam orang lain: sisa 1, kurang dari 2 yang diminta
        PeminjamanAlat::create([
            'kode_peminjaman' => 'P2', 'alat_id' => $alat->id, 'peminjam_type' => 'umum', 'nama_peminjam_luar' => 'Tamu',
            'jumlah_pinjam' => 2, 'tgl_pinjam' => now(), 'tgl_kembali_rencana' => now()->addDay(),
            'status' => 'dipinjam', 'keperluan' => '-',
        ]);

        $this->getJson(route('admin.notifikasi.reservasi'))
            ->assertJsonPath('pinjam_count', 1)
            ->assertJsonPath('pinjam_items.0.stok_cukup', false);
        $this->get(route('jadwal.create'))->assertSee('Stok kurang (1)');

        $this->post(route('peminjaman.reject', PeminjamanAlat::where('status', 'menunggu')->value('id')), ['catatan_admin' => 'Stok habis']);

        $this->getJson(route('admin.notifikasi.reservasi'))->assertJson(['pinjam_count' => 0, 'pinjam_items' => []]);
        $this->get(route('jadwal.create'))->assertSee('<div id="adminNotifPinjam" class="d-none">', false);
    }
}

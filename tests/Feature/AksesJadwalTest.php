<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesJadwalTest extends TestCase
{
    use RefreshDatabase;

    private JadwalPraktikum $jadwal;

    private array $data = [
        'judul' => 'Baru', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2027-01-05',
        'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->jadwal = JadwalPraktikum::create(['judul' => 'Jadwal Lama', 'tanggal' => '2027-01-04'] + $this->data);
    }

    private function loginGuru(): void
    {
        $this->actingAs(Guru::create([
            'nama' => 'Guru', 'username' => 'guru', 'password' => 'password',
            'no_induk' => '1', 'status' => 'PNS', 'gender' => 'Laki-laki', 'telepon' => '08',
        ]), 'guru');
    }

    public function test_guru_hanya_bisa_melihat_jadwal(): void
    {
        $this->loginGuru();

        $this->get('/guru/jadwal')->assertOk()
            ->assertSee('Jadwal Lama')
            ->assertSee(route('guru.reservasi.index'))
            ->assertDontSee('Tambah Jadwal')
            ->assertDontSee('Aksi')
            ->assertDontSee('Hapus');
        $this->get('/guru/dashboard')->assertOk();
    }

    public function test_guru_tidak_bisa_mengubah_jadwal_lewat_url_langsung(): void
    {
        $this->loginGuru();
        $id = $this->jadwal->id;

        // Route yang dulu dipakai bersama admin
        $this->get('/jadwal/create')->assertRedirect('/login');
        $this->post('/jadwal', $this->data)->assertRedirect('/login');
        $this->put("/jadwal/{$id}", $this->data)->assertRedirect('/login');
        $this->delete("/jadwal/{$id}")->assertRedirect('/login');

        // Route khusus guru yang sudah dihapus
        $this->get('/guru/jadwal/create')->assertNotFound();
        $this->post('/guru/jadwal', $this->data)->assertMethodNotAllowed();
        $this->put("/guru/jadwal/{$id}", $this->data)->assertNotFound();
        $this->delete("/guru/jadwal/{$id}")->assertNotFound();

        $this->assertDatabaseCount('jadwal_praktikums', 1);
        $this->assertSame('Jadwal Lama', $this->jadwal->fresh()->judul);
    }

    public function test_menu_jadwal_dan_booking_digabung_hanya_untuk_admin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']), 'web');
        $this->get('/jadwal')->assertOk()->assertSeeInOrder([
            'Jadwal &amp; Booking Lab', 'id="sidebarJadwalBadge"',
            'Pengajuan Booking', 'id="sidebarReservasiBadge"', 'Data Jadwal', 'Tambah Jadwal', 'Modul Pembelajaran',
        ], false)->assertDontSee('Jadwal Laboratorium');
        $this->post('/logout');

        $this->loginGuru();
        $this->get('/guru/jadwal')->assertOk()
            ->assertSeeInOrder(['Jadwal Laboratorium', 'Data Jadwal', 'Booking Lab', 'Modul Pembelajaran'])
            ->assertDontSee('id="sidebarReservasiBadge"', false);
        $this->post('/logout');

        $this->actingAs(Siswa::create([
            'nis' => '1', 'nama' => 'Siswa', 'username' => 'siswa', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]), 'siswa');
        $this->get('/siswa/reservasi')->assertOk()
            ->assertSeeInOrder(['Jadwal Laboratorium', 'Lihat Jadwal', 'Booking Lab'])
            ->assertDontSee('id="sidebarReservasiBadge"', false);
    }

    public function test_admin_tetap_bisa_mengelola_jadwal(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $id = $this->jadwal->id;

        $this->get('/jadwal')->assertOk()->assertSee('Tambah Jadwal')->assertSee('Aksi')->assertSee('Hapus');
        $this->get('/jadwal/create')->assertOk();
        $this->get("/jadwal/{$id}/edit")->assertOk();

        $this->post('/jadwal', $this->data)->assertRedirect('/jadwal');
        $this->assertDatabaseCount('jadwal_praktikums', 2);
        $this->put("/jadwal/{$id}", ['judul' => 'Diubah', 'tanggal' => '2027-01-04'] + $this->data)->assertRedirect('/jadwal');
        $this->assertSame('Diubah', $this->jadwal->fresh()->judul);
        $this->delete("/jadwal/{$id}")->assertRedirect('/jadwal');
        $this->assertDatabaseCount('jadwal_praktikums', 1);
    }
}

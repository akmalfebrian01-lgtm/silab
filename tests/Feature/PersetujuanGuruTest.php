<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PersetujuanGuruTest extends TestCase
{
    use RefreshDatabase;

    private function daftarGuru(array $override = [])
    {
        return $this->post('/register', array_merge([
            'role' => 'guru',
            'nama' => 'Guru Baru',
            'username' => 'gurubaru',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_induk' => '998877',
            'status' => 'Honorer',
            'gender' => 'Perempuan',
            'telepon' => '0812',
        ], $override));
    }

    private function login(string $password = 'password123')
    {
        return $this->from('/login')->post('/login', ['login_id' => 'gurubaru', 'password' => $password]);
    }

    public function test_register_guru_berstatus_menunggu_dan_tidak_langsung_login(): void
    {
        // status_akun dari request harus diabaikan
        $this->daftarGuru(['status_akun' => 'disetujui'])->assertRedirect('/login');

        $this->assertGuest('guru');
        $this->assertDatabaseHas('guru', [
            'username' => 'gurubaru',
            'status' => 'Honorer',
            'status_akun' => 'menunggu',
        ]);
    }

    public function test_guru_menunggu_tidak_bisa_login(): void
    {
        $this->daftarGuru();

        $this->login()->assertSessionHasErrors(['login_id' => 'Akun guru Anda masih menunggu persetujuan Admin.']);
        $this->assertGuest('guru');
    }

    public function test_status_menunggu_tidak_dibocorkan_kalau_password_salah(): void
    {
        $this->daftarGuru();

        $this->login('salah')->assertSessionHasErrors([
            'login_id' => 'Username/NIP/NIS atau Password yang Anda masukkan salah.',
        ]);
    }

    public function test_guru_bisa_login_setelah_disetujui_admin(): void
    {
        $this->daftarGuru();
        $guru = Guru::firstOrFail();
        $admin = User::factory()->create();

        $this->actingAs($admin, 'web')->get('/guru')->assertOk()->assertSee(route('guru.approve', $guru));
        $this->actingAs($admin, 'web')->post(route('guru.approve', $guru))->assertSessionHas('success');
        $this->post('/logout');

        $this->login()->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($guru->fresh(), 'guru');
    }

    public function test_lonceng_admin_menampilkan_guru_menunggu_sampai_disetujui(): void
    {
        $this->daftarGuru(['nama' => '<b>Rina</b>']);
        $guru = Guru::firstOrFail();
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson(route('admin.notifikasi.reservasi'))
            ->assertJson(['count' => 0, 'guru_count' => 1])
            ->assertJsonPath('guru_items.0.no_induk', '998877')
            ->assertJsonMissingPath('guru_items.0.password');
        $this->get(route('jadwal.create'))->assertOk()
            ->assertSee('<div id="adminNotifGuru" class="">', false)
            ->assertSee('1 Baru')
            ->assertSee('NIP 998877')
            ->assertSee('<b>Rina</b>')
            ->assertDontSee('<b>Rina</b>', false);

        $this->post(route('guru.approve', $guru));

        $this->getJson(route('admin.notifikasi.reservasi'))->assertJson(['guru_count' => 0, 'guru_items' => []]);
        $this->get(route('jadwal.create'))
            ->assertSee('<div id="adminNotifGuru" class="d-none">', false)
            ->assertSee('0 Baru')
            ->assertDontSee('NIP 998877');
    }

    public function test_selain_admin_tidak_bisa_menyetujui(): void
    {
        $this->daftarGuru();
        $baru = Guru::firstOrFail();

        $this->post(route('guru.approve', $baru))->assertRedirect('/login');

        $guruLama = Guru::create([
            'nama' => 'Guru Lama', 'username' => 'gurulama', 'password' => 'password123',
            'no_induk' => '1', 'status' => 'PNS', 'gender' => 'Laki-laki', 'telepon' => '08',
        ]);
        $this->actingAs($guruLama, 'guru')->post(route('guru.approve', $baru))->assertRedirect('/login');

        $this->assertTrue($baru->fresh()->menungguPersetujuan());
    }

    public function test_guru_yang_sudah_ada_sebelum_migration_tetap_bisa_login(): void
    {
        $migration = require database_path('migrations/2026_12_24_000002_add_status_akun_to_guru_table.php');
        $migration->down();

        DB::table('guru')->insert([
            'nama' => 'Guru Lama', 'username' => 'gurubaru', 'password' => bcrypt('password123'),
            'no_induk' => '1', 'status' => 'Kontrak', 'gender' => 'Laki-laki', 'telepon' => '08',
        ]);

        $migration->up();

        $this->login()->assertRedirect('/guru/dashboard');
        $this->assertAuthenticated('guru');
        $this->assertDatabaseHas('guru', ['status' => 'Kontrak', 'status_akun' => 'disetujui']);
    }
}

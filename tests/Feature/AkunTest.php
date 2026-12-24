<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['name' => 'Akmal', 'email' => 'a@silab.test', 'role' => 'admin', 'password' => 'password-lama']);
    }

    private function guru(): Guru
    {
        return Guru::create(['nama' => 'Rina', 'username' => 'rina', 'password' => 'password-lama', 'no_induk' => '1',
            'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08']);
    }

    private function siswa(): Siswa
    {
        return Siswa::create(['nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password-lama',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08']);
    }

    public function test_admin_menambah_admin_baru_yang_bisa_login(): void
    {
        $this->actingAs($this->admin, 'web');
        $this->get('/admin')->assertOk()->assertSee('a@silab.test');
        $this->get('/admin/create')->assertOk();

        $this->post('/admin', ['name' => 'Baru', 'email' => 'baru@silab.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/admin');
        $this->assertDatabaseHas('users', ['email' => 'baru@silab.test', 'role' => 'admin']);
        $this->post('/logout');

        $this->post('/login', ['login_id' => 'baru@silab.test', 'password' => 'rahasia123'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Data Admin');
    }

    public function test_nama_dan_email_admin_harus_unik(): void
    {
        $this->actingAs($this->admin, 'web')->post('/admin', [
            'name' => 'Akmal', 'email' => 'a@silab.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors(['name' => 'Nama sudah dipakai.', 'email' => 'Email sudah dipakai.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_mengubah_dan_menghapus_admin_lain_tapi_bukan_diri_sendiri(): void
    {
        $lain = User::factory()->create(['name' => 'Lain', 'role' => 'admin', 'password' => 'password-lama']);
        $this->actingAs($this->admin, 'web');

        $this->get("/admin/{$lain->id}/edit")->assertOk();
        $this->put("/admin/{$lain->id}", ['name' => 'Lain 2', 'email' => 'lain@silab.test', 'password' => ''])->assertRedirect('/admin');
        $this->assertSame('Lain 2', $lain->fresh()->name);
        $this->assertTrue(Hash::check('password-lama', $lain->fresh()->password));

        // Akun sendiri: tidak bisa dihapus, dan ganti password tidak bisa melewati password lama
        $this->delete("/admin/{$this->admin->id}")->assertSessionHas('error');
        $this->get("/admin/{$this->admin->id}/edit")->assertRedirect('/profil');
        $this->put("/admin/{$this->admin->id}", ['name' => 'X', 'email' => 'x@silab.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/profil');
        $this->assertSame('Akmal', $this->admin->fresh()->name);
        $this->assertTrue(Hash::check('password-lama', $this->admin->fresh()->password));

        $this->delete("/admin/{$lain->id}")->assertRedirect('/admin');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_guru_dan_siswa_tidak_bisa_membuka_data_admin(): void
    {
        foreach (['guru' => $this->guru(), 'siswa' => $this->siswa()] as $guard => $user) {
            $this->actingAs($user, $guard);
            $this->get('/admin')->assertRedirect('/login');
            $this->post('/admin', ['name' => 'X'])->assertRedirect('/login');
            $this->delete("/admin/{$this->admin->id}")->assertRedirect('/login');
            $this->post('/logout');
        }
        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_mengubah_profil_sendiri(): void
    {
        $this->actingAs($this->admin, 'web')->get('/profil')->assertOk()->assertSee('a@silab.test');
        $this->put('/profil', ['name' => 'Akmal F', 'email' => 'a@silab.test'])->assertRedirect('/profil')->assertSessionHasNoErrors();

        $this->assertSame('Akmal F', $this->admin->fresh()->name);
        $this->assertTrue(Hash::check('password-lama', $this->admin->fresh()->password));
    }

    public function test_ganti_password_harus_dengan_password_lama(): void
    {
        foreach (['guru' => $this->guru(), 'siswa' => $this->siswa()] as $guard => $user) {
            $this->actingAs($user, $guard)->get('/profil')->assertOk();
            $baru = ['telepon' => '0812', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'];

            $this->put('/profil', $baru)->assertSessionHasErrors('password_lama');
            $this->put('/profil', $baru + ['password_lama' => 'salah'])->assertSessionHasErrors(['password_lama' => 'Password lama salah.']);
            $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));

            $this->put('/profil', $baru + ['password_lama' => 'password-lama'])->assertSessionHasNoErrors();
            $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
            $this->assertSame('0812', $user->fresh()->telepon);
            $this->post('/logout');

            $this->post('/login', ['login_id' => $user->username, 'password' => 'rahasia123'])->assertRedirect("/{$guard}/dashboard");
            $this->post('/logout');
        }
    }

    public function test_guru_dan_siswa_tidak_bisa_mengubah_identitasnya(): void
    {
        [$guru, $siswa] = [$this->guru(), $this->siswa()];
        $this->actingAs($guru, 'guru')->put('/profil', ['telepon' => '09', 'nama' => 'X', 'no_induk' => '9', 'status_akun' => 'menunggu']);
        $this->post('/logout');
        $this->actingAs($siswa, 'siswa')->put('/profil', ['telepon' => '09', 'nama' => 'X', 'nis' => '9', 'kelas' => 'XII']);

        $this->assertSame(['Rina', '1', 'disetujui', '09'], array_values($guru->fresh()->only('nama', 'no_induk', 'status_akun', 'telepon')));
        $this->assertSame(['Budi', '1', 'X', '09'], array_values($siswa->fresh()->only('nama', 'nis', 'kelas', 'telepon')));
    }
}

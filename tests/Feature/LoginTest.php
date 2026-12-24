<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Guru;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_admin_can_login()
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'login_id' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated('web');
    }

    public function test_guru_can_login()
    {
        $guru = Guru::create([
            'nama' => 'Guru Test',
            'username' => 'gurutest',
            'password' => bcrypt('password'),
            'no_induk' => '123456',
            'status' => 'PNS',
            'gender' => 'Laki-laki',
            'telepon' => '08123456789',
        ]);

        $response = $this->post('/login', [
            'login_id' => 'gurutest',
            'password' => 'password',
        ]);

        $response->assertRedirect('/guru/dashboard');
        $this->assertAuthenticated('guru');
    }

    public function test_siswa_can_login()
    {
        $siswa = \App\Models\Siswa::create([
            'nis' => '12345',
            'nama' => 'Siswa Test',
            'username' => 'siswatest',
            'password' => bcrypt('password'),
            'gender' => 'Laki-laki',
            'kelas' => 'X RPL 1',
            'telepon' => '08987654321',
        ]);

        $response = $this->post('/login', [
            'login_id' => 'siswatest',
            'password' => 'password',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticated('siswa');
    }

    public static function akunIngatSaya(): array
    {
        return ['admin' => ['web', '/dashboard'], 'guru' => ['guru', '/guru/dashboard'], 'siswa' => ['siswa', '/siswa/dashboard']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('akunIngatSaya')]
    public function test_ingat_saya_tetap_login_setelah_sesi_habis(string $guard, string $dashboard): void
    {
        $umum = ['username' => 'rina', 'password' => 'password', 'gender' => 'Perempuan', 'telepon' => '08'];
        $akun = match ($guard) {
            'web' => User::factory()->create(['email' => 'rina', 'name' => 'rina', 'remember_token' => null]),
            'guru' => Guru::create($umum + ['nama' => 'Rina', 'no_induk' => '1', 'status' => 'PNS']),
            'siswa' => \App\Models\Siswa::create($umum + ['nama' => 'Rina', 'nis' => '1', 'kelas' => 'X']),
        };
        $namaCookie = auth()->guard($guard)->getRecallerName();
        $sesiBaru = function () {
            $this->flushSession();
            $this->app['auth']->forgetGuards();
        };

        // Tanpa dicentang tidak ada yang disimpan
        $this->post('/login', ['login_id' => 'rina', 'password' => 'password'])->assertRedirect($dashboard)->assertCookieMissing($namaCookie);
        $sesiBaru();
        $this->get($dashboard)->assertRedirect('/login');

        $cookie = $this->post('/login', ['login_id' => 'rina', 'password' => 'password', 'remember' => 'on'])
            ->assertRedirect($dashboard)->getCookie($namaCookie)->getValue();
        $sesiBaru();
        $this->withCookie($namaCookie, $cookie)->get($dashboard)->assertOk();
        $this->assertAuthenticatedAs($akun, $guard);

        // Setelah logout, cookie lama tidak berlaku lagi
        $this->post('/logout');
        $sesiBaru();
        $this->withCookie($namaCookie, $cookie)->get($dashboard)->assertRedirect('/login');
    }
}

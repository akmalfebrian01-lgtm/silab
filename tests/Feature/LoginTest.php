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
}

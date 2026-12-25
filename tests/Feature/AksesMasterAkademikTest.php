<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesMasterAkademikTest extends TestCase
{
    use RefreshDatabase;

    public function test_data_kelas_dan_mapel_khusus_admin(): void
    {
        $guru = Guru::create(['nama' => 'Rina', 'username' => 'rina', 'password' => 'password', 'no_induk' => '1',
            'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08']);
        $kelas = Kelas::create(['nama_kelas' => '10.1', 'tingkat' => '10', 'jurusan' => 'Umum']);

        $this->actingAs($guru, 'guru');
        $this->get(route('kelas.index'))->assertRedirect('/login');
        $this->get(route('mapel.index'))->assertRedirect('/login');
        $this->post(route('kelas.store'), ['nama_kelas' => '10.9', 'tingkat' => '10'])->assertRedirect('/login');
        $this->delete(route('kelas.destroy', $kelas->id))->assertRedirect('/login');
        $this->assertSame(['10.1'], Kelas::pluck('nama_kelas')->all());

        $this->app['auth']->forgetGuards();
        $this->flushSession()->actingAs(User::factory()->create(), 'web');
        $this->get(route('kelas.index'))->assertOk();
        $this->get(route('mapel.index'))->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PHPUnit tidak menjalankan JavaScript, jadi yang diperiksa adalah script yang dikirim ke browser:
 * semua data pengguna di template innerHTML harus lewat escapeHtml().
 */
class XssTest extends TestCase
{
    use RefreshDatabase;

    private function assertDataDiEscape(string $html, array $fields): void
    {
        $this->assertStringContainsString('function escapeHtml(value)', $html);

        foreach ($fields as $field) {
            $this->assertStringContainsString('${escapeHtml(' . $field . ')}', $html);
        }

        $this->assertDoesNotMatchRegularExpression('/\$\{\s*(s|item|guru|pinjam)\.(?!(has_conflict|sudah_lewat|stok_cukup|stok_alat_cukup|alat)\s*\?)/', $html);
    }

    public function test_form_booking_meng_escape_data_slot(): void
    {
        $siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Siswa', 'username' => 'siswa', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);

        $html = $this->actingAs($siswa, 'siswa')->get(route('siswa.reservasi.create'))->assertOk()->getContent();

        $this->assertDataDiEscape($html, ['s.judul', 's.sumber', 's.waktu_mulai', 's.waktu_selesai']);
    }

    public function test_form_jadwal_dan_notifikasi_admin_meng_escape_data(): void
    {
        $html = $this->actingAs(User::factory()->create(), 'web')->get(route('jadwal.create'))->assertOk()->getContent();

        $this->assertDataDiEscape($html, ['s.judul', 'item.pemohon', 'item.judul', 'item.lokasi', 'item.alat', 'guru.nama', 'guru.no_induk', 'pinjam.nama', 'pinjam.alat']);
    }
}

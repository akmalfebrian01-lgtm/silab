<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkademikLabSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 3 Guru Berbeda untuk Kimia, Biologi, dan Fisika
        $guruKimia = Guru::updateOrCreate(
            ['username' => 'guru_kimia'],
            [
                'no_induk' => '198501102010012001',
                'nama' => 'Dra. Maya Lestari, M.Pd. (Guru Kimia)',
                'password' => Hash::make('password'),
                'gender' => 'Perempuan',
                'status' => 'PNS',
                'alamat' => 'Jl. Laboratorium Kimia No. 12',
                'telepon' => '081234567891',
            ]
        );

        $guruBiologi = Guru::updateOrCreate(
            ['username' => 'guru_biologi'],
            [
                'no_induk' => '198803152012012002',
                'nama' => 'Dr. Siti Rahma, S.Pd. (Guru Biologi)',
                'password' => Hash::make('password'),
                'gender' => 'Perempuan',
                'status' => 'PNS',
                'alamat' => 'Jl. Laboratorium Biologi No. 45',
                'telepon' => '081234567892',
            ]
        );

        $guruFisika = Guru::updateOrCreate(
            ['username' => 'guru_fisika'],
            [
                'no_induk' => '198207222008011003',
                'nama' => 'Budi Hartono, M.Si. (Guru Fisika)',
                'password' => Hash::make('password'),
                'gender' => 'Laki-laki',
                'status' => 'PNS',
                'alamat' => 'Jl. Laboratorium Fisika No. 78',
                'telepon' => '081234567893',
            ]
        );

        // 2. Buat Mata Pelajaran Terpisah untuk Masing-masing Lab
        MataPelajaran::updateOrCreate(
            ['kode_mapel' => 'KIM-LAB-10'],
            [
                'nama_mapel' => 'Praktikum Kimia Dasar & Analisis',
                'kategori_lab' => 'Kimia',
                'guru_id' => $guruKimia->id,
                'deskripsi' => 'Pengujian larutan asam-basa, titrasi, termokimia, dan keselamatan bahan kimia (MSDS).',
            ]
        );

        MataPelajaran::updateOrCreate(
            ['kode_mapel' => 'BIO-LAB-10'],
            [
                'nama_mapel' => 'Praktikum Biologi Sel & Jaringan',
                'kategori_lab' => 'Biologi',
                'guru_id' => $guruBiologi->id,
                'deskripsi' => 'Pengamatan mikroskopis sel epidermis, uji fotosintesis Sachs, dan preparat basah.',
            ]
        );

        MataPelajaran::updateOrCreate(
            ['kode_mapel' => 'FIS-LAB-10'],
            [
                'nama_mapel' => 'Praktikum Fisika Terapan & Mekanika',
                'kategori_lab' => 'Fisika',
                'guru_id' => $guruFisika->id,
                'deskripsi' => 'Pengukuran presisi jangka sorong/mikrometer sekrup, hukum Ohm, dan lensa optik.',
            ]
        );
    }
}

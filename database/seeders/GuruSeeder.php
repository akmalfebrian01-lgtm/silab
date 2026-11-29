<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Guru::create([
            'no_induk' => '45345',
            'nama' => 'Ary Munandar',
            'username' => 'guru',
            'password' => '123456', // Will be hashed automatically by the model cast
            'telepon' => '323',
            'status' => 'PNS',
            'gender' => 'Laki-laki',
        ]);

        \App\Models\Guru::create([
            'no_induk' => '2987601999',
            'nama' => 'chairani munaf',
            'username' => 'chairani', // Changed from 'guru' to respect unique constraint
            'password' => '123456',
            'telepon' => '08765234',
            'status' => 'PNS',
            'gender' => 'Perempuan',
        ]);

        \App\Models\Guru::create([
            'no_induk' => '567',
            'nama' => 'fth',
            'username' => 'fgh',
            'password' => '123456',
            'telepon' => 'fgh',
            'status' => 'PNS',
            'gender' => 'Laki-laki',
        ]);
    }
}

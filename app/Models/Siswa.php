<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];
    
    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function peminjamans()
    {
        return $this->hasMany(PeminjamanAlat::class, 'siswa_id');
    }

    public function nilais()
    {
        return $this->hasMany(NilaiPraktikum::class, 'siswa_id');
    }

    public function presensis()
    {
        return $this->hasMany(PresensiPraktikum::class, 'siswa_id');
    }

    public function kelompoks()
    {
        return $this->belongsToMany(KelompokPraktikum::class, 'kelompok_siswa', 'siswa_id', 'kelompok_praktikum_id');
    }

    public function getKelasModelAttribute()
    {
        return Kelas::where('nama_kelas', $this->kelas)->first();
    }
}

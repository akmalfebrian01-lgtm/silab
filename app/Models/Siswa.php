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
        'remember_token',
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

    public function getKelasModelAttribute()
    {
        return Kelas::where('nama_kelas', $this->kelas)->first();
    }
}

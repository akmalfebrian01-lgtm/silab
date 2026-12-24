<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Guru extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'guru';

    protected $fillable = [
        'no_induk',
        'nama',
        'username',
        'password',
        'gender',
        'status',
        'status_akun',
        'alamat',
        'telepon',
        'foto',
    ];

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

    public function menungguPersetujuan(): bool
    {
        return $this->status_akun === 'menunggu';
    }

    public function peminjamans()
    {
        return $this->hasMany(PeminjamanAlat::class, 'guru_id');
    }

    public function mataPelajarans()
    {
        return $this->hasMany(MataPelajaran::class, 'guru_id');
    }
}

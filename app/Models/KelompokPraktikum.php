<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokPraktikum extends Model
{
    use HasFactory;

    protected $table = 'kelompok_praktikums';

    protected $fillable = [
        'nama_kelompok',
        'kelas_id',
        'jadwal_praktikum_id',
        'ketua_siswa_id',
        'keterangan',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id');
    }

    public function ketua()
    {
        return $this->belongsTo(Siswa::class, 'ketua_siswa_id');
    }

    public function anggotas()
    {
        return $this->belongsToMany(Siswa::class, 'kelompok_siswa', 'kelompok_praktikum_id', 'siswa_id')
                    ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'wali_guru_id',
    ];

    public function waliGuru()
    {
        return $this->belongsTo(Guru::class, 'wali_guru_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas', 'nama_kelas');
    }

    public function kelompoks()
    {
        return $this->hasMany(KelompokPraktikum::class, 'kelas_id');
    }
}

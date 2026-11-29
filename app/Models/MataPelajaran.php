<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'guru_id',
        'kategori_lab',
        'deskripsi',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function nilais()
    {
        return $this->hasMany(NilaiPraktikum::class, 'mata_pelajaran_id');
    }

    public function getKategoriBadgeAttribute()
    {
        return match($this->kategori_lab) {
            'Kimia' => '<span class="badge bg-warning text-dark"><i class="fas fa-vial me-1"></i> Lab Kimia</span>',
            'Biologi' => '<span class="badge bg-success"><i class="fas fa-dna me-1"></i> Lab Biologi</span>',
            'Fisika' => '<span class="badge bg-primary"><i class="fas fa-atom me-1"></i> Lab Fisika</span>',
            'Komputer' => '<span class="badge bg-info text-dark"><i class="fas fa-laptop-code me-1"></i> Lab Komputer</span>',
            default => '<span class="badge bg-secondary"><i class="fas fa-flask me-1"></i> ' . $this->kategori_lab . '</span>',
        };
    }
}

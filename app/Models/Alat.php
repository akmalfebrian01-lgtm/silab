<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function peminjamans()
    {
        return $this->hasMany(PeminjamanAlat::class, 'alat_id');
    }

    public function getJumlahDipinjamAttribute()
    {
        return $this->peminjamans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->sum('jumlah_pinjam');
    }

    public function getStokTersediaAttribute()
    {
        $tersedia = $this->jumlah - $this->jumlah_dipinjam;
        return max(0, $tersedia);
    }
}

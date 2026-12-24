<?php

namespace App\Models;

use Carbon\Carbon;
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

    /**
     * Sisa alat pada jam sebuah booking, setelah dikurangi alat yang sudah dijanjikan
     * atau masih dipinjam pada waktu itu. Dua booking di jam berbeda boleh memakai alat yang sama.
     */
    public function stokUntukBooking(string $tanggal, string $mulai, string $selesai): int
    {
        $tanggal = Carbon::parse($tanggal)->toDateString();
        $mulai = Carbon::parse($mulai)->format('H:i');
        $selesai = Carbon::parse($selesai)->format('H:i');

        $terpakai = $this->peminjamans()
            ->with('reservasiLab')
            ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
            ->get()
            ->filter(function (PeminjamanAlat $pinjam) use ($tanggal, $mulai, $selesai) {
                $kembali = $pinjam->tgl_kembali_rencana->toDateString();

                // Belum kembali padahal sudah lewat batas: jangan dianggap tersedia
                if ($pinjam->status !== 'disetujui' && $kembali < now()->toDateString()) {
                    return true;
                }

                if ($booking = $pinjam->reservasiLab) {
                    return $booking->tanggal->toDateString() === $tanggal
                        && Carbon::parse($booking->waktu_mulai)->format('H:i') < $selesai
                        && Carbon::parse($booking->waktu_selesai)->format('H:i') > $mulai;
                }

                return $pinjam->tgl_pinjam->toDateString() <= $tanggal && $kembali >= $tanggal;
            })
            ->sum('jumlah_pinjam');

        return max(0, $this->jumlah - $terpakai);
    }

    public function getStokTersediaAttribute()
    {
        $tersedia = $this->jumlah - $this->jumlah_dipinjam;
        return max(0, $tersedia);
    }
}

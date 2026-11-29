<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_praktikums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('guru_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->foreignId('mata_pelajaran_id')->nullable()->constrained('mata_pelajarans')->onDelete('set null');
            $table->foreignId('jadwal_praktikum_id')->nullable()->constrained('jadwal_praktikums')->onDelete('set null');
            $table->string('topik_praktikum'); // Contoh: Uji Asam Basa, Pengamatan Sel, Jaringan LAN
            $table->decimal('nilai_pretest', 5, 2)->default(0);
            $table->decimal('nilai_keterampilan', 5, 2)->default(0); // Sikap K3 & Psikomotorik Lab
            $table->decimal('nilai_laporan', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->enum('predikat', ['A', 'B', 'C', 'D'])->default('B');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_praktikums');
    }
};

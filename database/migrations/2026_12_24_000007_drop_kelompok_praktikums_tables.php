<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fitur kelompok praktikum tidak dipakai.
     */
    public function up(): void
    {
        Schema::dropIfExists('kelompok_siswa');
        Schema::dropIfExists('kelompok_praktikums');
    }

    public function down(): void
    {
        Schema::create('kelompok_praktikums', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('jadwal_praktikum_id')->nullable()->constrained('jadwal_praktikums')->onDelete('set null');
            $table->foreignId('ketua_siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kelompok_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_praktikum_id')->constrained('kelompok_praktikums')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['kelompok_praktikum_id', 'siswa_id']);
        });
    }
};

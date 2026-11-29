<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjaman_alats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique();
            $table->foreignId('alat_id')->constrained('alats')->onDelete('cascade');
            $table->enum('peminjam_type', ['siswa', 'guru', 'umum'])->default('siswa');
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
            $table->foreignId('guru_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->string('nama_peminjam_luar')->nullable(); // Untuk peminjam non-akun / umum
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Admin/Laboran yang memproses
            $table->integer('jumlah_pinjam')->default(1);
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali_rencana');
            $table->dateTime('tgl_kembali_aktual')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan', 'terlambat'])->default('menunggu');
            $table->enum('kondisi_pinjam', ['Bagus', 'Rusak'])->default('Bagus');
            $table->enum('kondisi_kembali', ['Bagus', 'Rusak', 'Hilang'])->nullable();
            $table->text('keperluan');
            $table->text('catatan_admin')->nullable();
            $table->decimal('denda', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_alats');
    }
};

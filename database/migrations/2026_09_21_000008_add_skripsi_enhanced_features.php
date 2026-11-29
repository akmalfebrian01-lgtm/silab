<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add fields to nilai_praktikums for Student Report upload & Teacher Feedback
        Schema::table('nilai_praktikums', function (Blueprint $table) {
            $table->string('file_laporan')->nullable()->after('topik_praktikum');
            $table->enum('status_laporan', ['belum_mengumpulkan', 'menunggu_koreksi', 'perlu_revisi', 'selesai'])
                  ->default('belum_mengumpulkan')
                  ->after('file_laporan');
            $table->dateTime('tgl_pengumpulan')->nullable()->after('status_laporan');
            $table->text('feedback_guru')->nullable()->after('catatan');
        });

        // 2. Add stock alert & expiry date to bahans
        Schema::table('bahans', function (Blueprint $table) {
            $table->integer('stok_minimum')->default(5)->after('jumlah');
            $table->string('satuan')->default('Unit')->after('stok_minimum');
            $table->date('tgl_kadaluarsa')->nullable()->after('satuan');
        });

        // 3. Create laporan_kerusakans table (Damage / Maintenance Tickets)
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->foreignId('alat_id')->constrained('alats')->onDelete('cascade');
            $table->enum('pelapor_type', ['guru', 'siswa', 'admin'])->default('guru');
            $table->foreignId('guru_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
            $table->text('deskripsi_kerusakan');
            $table->string('lokasi_lab')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->enum('tingkat_urgensi', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
            $table->enum('status', ['menunggu', 'dalam_perbaikan', 'selesai', 'dihapus_inventaris'])->default('menunggu');
            $table->text('tindakan_petugas')->nullable();
            $table->decimal('biaya_perbaikan', 12, 2)->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 4. Create activity_logs table for Audit Trail
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_type'); // admin, guru, siswa
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name');
            $table->string('action');
            $table->text('description');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('laporan_kerusakans');

        Schema::table('bahans', function (Blueprint $table) {
            $table->dropColumn(['stok_minimum', 'satuan', 'tgl_kadaluarsa']);
        });

        Schema::table('nilai_praktikums', function (Blueprint $table) {
            $table->dropColumn(['file_laporan', 'status_laporan', 'tgl_pengumpulan', 'feedback_guru']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add guru_id, kelas_id, mata_pelajaran_id to jadwal_praktikums
        Schema::table('jadwal_praktikums', function (Blueprint $table) {
            $table->foreignId('guru_id')->nullable()->constrained('guru')->onDelete('set null')->after('id');
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null')->after('guru_id');
            $table->foreignId('mata_pelajaran_id')->nullable()->constrained('mata_pelajarans')->onDelete('set null')->after('kelas_id');
            $table->string('lokasi')->nullable()->after('deskripsi');
        });

        // 2. Fix nilai_praktikums status_laporan enum - update to include 'dikumpulkan' value
        // The dashboard controller checks for 'dikumpulkan' (submitted) status
        // Current enum: belum_mengumpulkan, menunggu_koreksi, perlu_revisi, selesai
        // We need to add 'dikumpulkan' which maps to 'menunggu_koreksi' conceptually
        // Instead of altering enum (complex in MySQL), we just update GuruDashboardController
        // to use correct status values

        // 3. Add 'jadwal_praktikum_id' relation to presensi_praktikums if not exists
        if (!Schema::hasColumn('presensi_praktikums', 'jadwal_praktikum_id')) {
            Schema::table('presensi_praktikums', function (Blueprint $table) {
                $table->foreignId('jadwal_praktikum_id')->nullable()->constrained('jadwal_praktikums')->onDelete('set null')->after('id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('jadwal_praktikums', function (Blueprint $table) {
            $table->dropForeign(['guru_id']);
            $table->dropForeign(['kelas_id']);
            $table->dropForeign(['mata_pelajaran_id']);
            $table->dropColumn(['guru_id', 'kelas_id', 'mata_pelajaran_id', 'lokasi']);
        });

        if (Schema::hasColumn('presensi_praktikums', 'jadwal_praktikum_id')) {
            Schema::table('presensi_praktikums', function (Blueprint $table) {
                $table->dropForeign(['jadwal_praktikum_id']);
                $table->dropColumn('jadwal_praktikum_id');
            });
        }
    }
};

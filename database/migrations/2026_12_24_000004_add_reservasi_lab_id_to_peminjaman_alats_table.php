<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Diisi hanya untuk alat yang diminta bersama booking lab; peminjaman biasa tetap null.
     */
    public function up(): void
    {
        Schema::table('peminjaman_alats', function (Blueprint $table) {
            $table->foreignId('reservasi_lab_id')->nullable()->after('alat_id')->constrained('reservasi_labs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_alats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reservasi_lab_id');
        });
    }
};

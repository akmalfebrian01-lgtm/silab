<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_labs', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        DB::table('reservasi_labs')->where('status', 'dibatalkan')->update(['status' => 'ditolak']);

        Schema::table('reservasi_labs', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->change();
        });
    }
};

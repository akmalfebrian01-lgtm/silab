<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Default 'disetujui' agar guru yang sudah ada dan yang dibuat admin tetap bisa login.
     */
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->enum('status_akun', ['menunggu', 'disetujui'])->default('disetujui')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('status_akun');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dipakai centang "Ingat Saya" saat guru dan siswa login.
     */
    public function up(): void
    {
        foreach (['guru', 'siswas'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->rememberToken()->after('password');
            });
        }
    }

    public function down(): void
    {
        foreach (['guru', 'siswas'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropRememberToken();
            });
        }
    }
};

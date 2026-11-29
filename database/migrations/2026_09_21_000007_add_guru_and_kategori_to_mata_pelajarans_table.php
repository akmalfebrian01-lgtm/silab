<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->foreignId('guru_id')->nullable()->after('nama_mapel')->constrained('guru')->onDelete('set null');
            $table->enum('kategori_lab', ['Kimia', 'Biologi', 'Fisika', 'Komputer', 'Lainnya'])->default('Kimia')->after('guru_id');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropForeign(['guru_id']);
            $table->dropColumn(['guru_id', 'kategori_lab']);
        });
    }
};

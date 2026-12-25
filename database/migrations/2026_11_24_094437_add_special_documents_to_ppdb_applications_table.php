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
        Schema::table('ppdb_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('ppdb_applications', 'surat_kematian')) {
                $table->string('surat_kematian')->nullable()->after('foto_rapot_paud');
            }
            if (!Schema::hasColumn('ppdb_applications', 'foto_desil')) {
                $table->string('foto_desil')->nullable()->after('surat_kematian');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_applications', function (Blueprint $table) {
            $table->dropColumn(['surat_kematian', 'foto_desil']);
        });
    }
};

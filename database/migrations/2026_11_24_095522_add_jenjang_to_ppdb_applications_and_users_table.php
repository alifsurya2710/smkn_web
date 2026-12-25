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
            if (!Schema::hasColumn('ppdb_applications', 'jenjang')) {
                $table->string('jenjang')->default('ra')->after('nisn'); // 'ra' or 'kober'
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'target_jenjang')) {
                $table->string('target_jenjang')->nullable()->after('email'); // 'ra' or 'kober'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_applications', function (Blueprint $table) {
            $table->dropColumn('jenjang');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('target_jenjang');
        });
    }
};

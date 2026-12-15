<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hasil rapat revisi: mesin dikategorikan Utility / Non-Utility,
 * sparepart dikelompokkan berdasarkan kepentingan (Critical / Major / Minor).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('equipment', 'category')) {
            Schema::table('equipment', function (Blueprint $table) {
                $table->string('category', 20)->nullable()->index()->after('asset_group'); // UTILITY / NON_UTILITY
            });
        }

        if (!Schema::hasColumn('spareparts', 'criticality')) {
            Schema::table('spareparts', function (Blueprint $table) {
                $table->string('criticality', 10)->nullable()->index()->after('category'); // CRITICAL / MAJOR / MINOR
            });
        }
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn('category');
        });

        Schema::table('spareparts', function (Blueprint $table) {
            $table->dropIndex(['criticality']);
            $table->dropColumn('criticality');
        });
    }
};

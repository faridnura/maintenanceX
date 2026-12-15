<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hasil rapat revisi: interval PM dalam jam/hari dan pembagian sesi
 * bila banyak mesin jatuh tempo pada tanggal yang sama.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('preventive_maintenances', 'session_no')) {
            return;
        }

        Schema::table('preventive_maintenances', function (Blueprint $table) {
            $table->unsignedInteger('interval_value')->nullable();                 // mis. 72
            $table->string('interval_unit', 10)->nullable();                       // DAYS / HOURS
            $table->unsignedTinyInteger('session_no')->nullable()->index();        // sesi ke-
            $table->string('session_time', 5)->nullable();                         // mis. 08:00
            $table->foreignId('session_technician_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('preventive_maintenances', function (Blueprint $table) {
            $table->dropForeign(['session_technician_id']);
            $table->dropIndex(['session_no']);
            $table->dropColumn(['interval_value', 'interval_unit', 'session_no', 'session_time', 'session_technician_id']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hasil rapat revisi: downtime dilaporkan operator, langsung ditugaskan ke teknisi,
 * diklasifikasikan (Minor/Moderate/Major) dan waktu pengerjaannya tercatat otomatis.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('equipment_downtimes', 'severity')) {
            return;
        }

        Schema::table('equipment_downtimes', function (Blueprint $table) {
            $table->string('severity', 10)->nullable()->index()->after('description'); // MINOR / MODERATE / MAJOR
            $table->foreignId('assigned_to')->nullable()->after('severity')->constrained('users')->nullOnDelete();
            $table->dateTime('assigned_at')->nullable()->after('assigned_to');
            $table->dateTime('work_started_at')->nullable()->after('assigned_at');
        });
    }

    public function down(): void
    {
        Schema::table('equipment_downtimes', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropIndex(['severity']);
            $table->dropColumn(['severity', 'assigned_to', 'assigned_at', 'work_started_at']);
        });
    }
};

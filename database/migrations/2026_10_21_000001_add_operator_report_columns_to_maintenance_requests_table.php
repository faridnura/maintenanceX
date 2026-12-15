<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alur Operator -> Admin -> Teknisi -> Admin -> Approval -> Work Order.
 *
 * Semua kolom NULLABLE / punya default sehingga data lama tidak terpengaruh.
 * Request lama otomatis bersumber 'LEGACY' dan tetap berjalan seperti semula.
 *
 * Catatan desain: kolom lama `engineer_id` tetap dipakai sebagai "pemohon/pelapor".
 * Pada laporan Operator, engineer_id = id Operator pelapor. Teknisi inspeksi
 * disimpan di kolom baru `assigned_technician_id`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('maintenance_requests', 'report_number')) {
                $table->string('report_number', 30)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('maintenance_requests', 'source')) {
                $table->string('source', 20)->default('LEGACY')->after('report_number');
            }
            if (! Schema::hasColumn('maintenance_requests', 'incident_at')) {
                $table->dateTime('incident_at')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'equipment_condition')) {
                // RUNNING (masih beroperasi) / STOPPED (berhenti)
                $table->string('equipment_condition', 20)->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'assigned_technician_id')) {
                $table->foreignId('assigned_technician_id')->nullable()
                    ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('maintenance_requests', 'info_request_note')) {
                $table->text('info_request_note')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'admin_reviewed_by')) {
                $table->foreignId('admin_reviewed_by')->nullable()
                    ->constrained('users')->nullOnDelete();
                $table->timestamp('admin_reviewed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            foreach (['assigned_technician_id', 'admin_reviewed_by'] as $fk) {
                if (Schema::hasColumn('maintenance_requests', $fk)) {
                    $table->dropConstrainedForeignId($fk);
                }
            }
            foreach (['report_number', 'source', 'incident_at', 'equipment_condition', 'info_request_note', 'admin_reviewed_at'] as $col) {
                if (Schema::hasColumn('maintenance_requests', $col)) {
                    if ($col === 'report_number') {
                        $table->dropUnique(['report_number']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};

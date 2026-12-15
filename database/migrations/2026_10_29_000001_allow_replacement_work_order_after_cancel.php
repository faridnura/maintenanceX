<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Work Order yang DIBATALKAN tidak boleh membuat Maintenance Request buntu.
 *
 * Aturan baru: satu Maintenance Request boleh punya banyak Work Order sepanjang
 * waktu (riwayat WO batal tetap tersimpan), tetapi hanya SATU yang aktif.
 * Keaktifan dijaga di aplikasi (row lock pada Maintenance Request + pengecekan
 * status != CANCELLED di WorkOrderController::store/update).
 *
 * Unique index diganti index biasa (dibuat dahulu agar foreign key tetap
 * punya index pendukung).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->index('maintenance_request_id', 'work_orders_maintenance_request_id_index');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropUnique('work_orders_maintenance_request_id_unique');
        });
    }

    public function down(): void
    {
        $duplicates = DB::table('work_orders')
            ->whereNotNull('maintenance_request_id')
            ->groupBy('maintenance_request_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicates) {
            throw new RuntimeException(
                'Rollback dibatalkan: ada Maintenance Request dengan lebih dari satu Work Order (riwayat WO batal). '
                . 'Gabungkan/hapus data tersebut secara manual sebelum mengembalikan unique index.'
            );
        }

        Schema::table('work_orders', function (Blueprint $table) {
            $table->unique('maintenance_request_id', 'work_orders_maintenance_request_id_unique');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropIndex('work_orders_maintenance_request_id_index');
        });
    }
};

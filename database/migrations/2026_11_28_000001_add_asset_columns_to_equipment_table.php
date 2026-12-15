<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menyesuaikan tabel equipment dengan struktur file ASET_JULI_2026.xlsx
 * (sheet PRODUKSI, KANTOR, KENDARAAN) tanpa mengubah isi datanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (!Schema::hasColumn('equipment', 'asset_group')) {
                $table->string('asset_group', 30)->nullable()->index()->after('equipment_code'); // PRODUKSI / KANTOR / KENDARAAN
                $table->unsignedSmallInteger('asset_no')->nullable()->after('asset_group');      // kolom NO di Excel
                $table->string('specification', 150)->nullable()->after('name');                 // SPESIFIKASI / tipe kendaraan
                $table->unsignedSmallInteger('year_acquired')->nullable()->after('specification'); // TAHUN
                $table->decimal('condition_rate', 4, 2)->nullable()->after('year_acquired');     // KONDISI (0.70 = 70%)
                $table->unsignedInteger('quantity')->nullable()->after('condition_rate');        // QTY
                $table->decimal('unit_price', 15, 2)->nullable()->after('quantity');             // HARGA
                $table->decimal('total_value', 15, 2)->nullable()->after('unit_price');          // JUMLAH
                $table->decimal('estimated_value', 15, 2)->nullable()->after('total_value');    // HARGA TAKSIRAN
            }

            // Di Excel lokasi hanya terisi di baris pertama tiap kelompok, jadi harus boleh kosong.
            $table->string('location', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropIndex(['asset_group']);
            $table->dropColumn([
                'asset_group', 'asset_no', 'specification', 'year_acquired',
                'condition_rate', 'quantity', 'unit_price', 'total_value', 'estimated_value',
            ]);
            // Kolom location sengaja tidak dikembalikan ke NOT NULL karena bisa gagal bila ada data kosong.
        });
    }
};

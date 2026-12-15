<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel antrean (queue) yang dibutuhkan QUEUE_CONNECTION=database.
 *
 * Sebelumnya .env memakai QUEUE_CONNECTION=database tetapi tabel `jobs` tidak pernah dibuat,
 * sehingga job antrean apa pun akan error. Migration ini AMAN dijalankan di database yang
 * sudah memiliki tabel tersebut (setiap tabel dicek dulu dengan hasTable) dan tidak
 * menyentuh tabel aplikasi yang sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedTinyInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }

        if (! Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: tabel ini bisa sudah ada sebelum migration ini dijalankan,
        // jadi rollback tidak boleh menghapusnya.
    }
};

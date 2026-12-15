<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Permintaan mentor: lokasi peralatan lebih rinci (divisi dan lantai).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('equipment', 'division')) {
            return;
        }

        Schema::table('equipment', function (Blueprint $table) {
            $table->string('division', 100)->nullable()->index()->after('location');
            $table->string('floor', 30)->nullable()->after('division');
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropIndex(['division']);
            $table->dropColumn(['division', 'floor']);
        });
    }
};

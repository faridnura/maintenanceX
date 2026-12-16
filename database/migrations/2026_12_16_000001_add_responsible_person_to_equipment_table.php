<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('equipment', 'responsible_person')) {
            Schema::table('equipment', function (Blueprint $table) {
                $table->string('responsible_person', 150)->nullable()->after('photo_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('equipment', 'responsible_person')) {
            Schema::table('equipment', function (Blueprint $table) {
                $table->dropColumn('responsible_person');
            });
        }
    }
};

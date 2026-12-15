<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('work_orders', 'approved_estimated_cost')) {
                $table->decimal('approved_estimated_cost', 14, 2)->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'actual_cost')) {
                $table->decimal('actual_cost', 14, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            foreach (['approved_estimated_cost', 'actual_cost'] as $column) {
                if (Schema::hasColumn('work_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

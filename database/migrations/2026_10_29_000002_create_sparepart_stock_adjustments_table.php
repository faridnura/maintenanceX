<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jejak setiap perubahan stok non-pemakaian: restock, koreksi, dan
 * pengembalian stok akibat pembatalan Work Order.
 * Pemakaian sparepart tetap dicatat di sparepart_usages.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart_stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sparepart_id')->constrained('spareparts');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('work_order_id')->nullable()->index();
            $table->string('type', 20);
            $table->integer('quantity_change');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->index(['sparepart_id', 'created_at'], 'stock_adj_sparepart_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_stock_adjustments');
    }
};

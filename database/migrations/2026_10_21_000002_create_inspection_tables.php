<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Inspeksi teknisi, rincian estimasi sparepart, lampiran foto, dan audit trail biaya.
 * Seluruh nilai uang memakai DECIMAL(15,2) (bukan float).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_request_id')->unique()
                ->constrained('maintenance_requests')->cascadeOnDelete();
            $table->foreignId('technician_id')->nullable()
                ->constrained('users')->nullOnDelete();

            // ASSIGNED, IN_PROGRESS, SUBMITTED, REVISION_REQUIRED, VALIDATED
            $table->string('status', 30)->default('ASSIGNED');

            $table->text('symptoms')->nullable();
            $table->text('root_cause')->nullable();
            $table->string('damage_level', 20)->nullable();          // MINOR/MODERATE/SEVERE
            $table->text('damaged_components')->nullable();
            $table->text('recommended_action')->nullable();
            // REPAIR / REPLACE_COMPONENT / FURTHER_INSPECTION
            $table->string('recommendation_type', 30)->nullable();

            // ESTIMASI (bukan biaya aktual)
            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('other_cost', 15, 2)->default(0);
            $table->string('other_cost_note')->nullable();
            $table->decimal('parts_total', 15, 2)->default(0);
            $table->decimal('total_estimate', 15, 2)->default(0);

            $table->unsignedInteger('revision_no')->default(0);
            $table->text('return_reason')->nullable();

            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->foreignId('validated_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_note')->nullable();

            $table->timestamps();
            $table->index('status');
        });

        Schema::create('maintenance_inspection_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')
                ->constrained('maintenance_inspections')->cascadeOnDelete();
            $table->foreignId('sparepart_id')->nullable()
                ->constrained('spareparts')->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            // true = harga cocok dengan data katalog sparepart; false = estimasi manual
            $table->boolean('price_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('maintenance_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_request_id')
                ->constrained('maintenance_requests')->cascadeOnDelete();
            $table->foreignId('inspection_id')->nullable()
                ->constrained('maintenance_inspections')->nullOnDelete();
            $table->foreignId('uploaded_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->string('type', 20);                 // REPORT / INSPECTION
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->timestamps();
        });

        Schema::create('maintenance_cost_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')
                ->constrained('maintenance_inspections')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            // TECHNICIAN_SUBMIT, ADMIN_CORRECTION, ADMIN_VALIDATE, REVISION_REQUESTED
            $table->string('action', 30);
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('maintenance_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_request_id')
                ->constrained('maintenance_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->string('event', 40);
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('maintenance_request_id');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('work_orders', 'inspection_id')) {
                $table->foreignId('inspection_id')->nullable()
                    ->constrained('maintenance_inspections')->nullOnDelete();
            }
            // Estimasi yang DISETUJUI (snapshot saat WO dibuat)
            if (! Schema::hasColumn('work_orders', 'approved_estimate')) {
                $table->decimal('approved_estimate', 15, 2)->nullable();
            }
            // Biaya AKTUAL (diisi saat WO selesai). NULL = belum dicatat.
            foreach (['actual_labor_cost', 'actual_parts_cost', 'actual_other_cost', 'actual_total_cost'] as $col) {
                if (! Schema::hasColumn('work_orders', $col)) {
                    $table->decimal($col, 15, 2)->nullable();
                }
            }
            if (! Schema::hasColumn('work_orders', 'test_result')) {
                $table->text('test_result')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (Schema::hasColumn('work_orders', 'inspection_id')) {
                $table->dropConstrainedForeignId('inspection_id');
            }
            foreach (['approved_estimate', 'actual_labor_cost', 'actual_parts_cost', 'actual_other_cost', 'actual_total_cost', 'test_result'] as $col) {
                if (Schema::hasColumn('work_orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('maintenance_status_histories');
        Schema::dropIfExists('maintenance_cost_audits');
        Schema::dropIfExists('maintenance_attachments');
        Schema::dropIfExists('maintenance_inspection_items');
        Schema::dropIfExists('maintenance_inspections');
    }
};

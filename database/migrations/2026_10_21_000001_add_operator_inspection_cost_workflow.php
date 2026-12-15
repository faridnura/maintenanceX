<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('maintenance_requests', 'reported_by')) {
                $table->foreignId('reported_by')->nullable()->after('engineer_id')
                    ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('maintenance_requests', 'incident_at')) {
                $table->dateTime('incident_at')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'equipment_condition')) {
                $table->string('equipment_condition', 30)->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'inspection_findings')) {
                $table->text('inspection_findings')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'root_cause')) {
                $table->text('root_cause')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'recommended_action')) {
                $table->text('recommended_action')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'estimated_labor_cost')) {
                $table->decimal('estimated_labor_cost', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('maintenance_requests', 'additional_cost')) {
                $table->decimal('additional_cost', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('maintenance_requests', 'estimated_total_cost')) {
                $table->decimal('estimated_total_cost', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('maintenance_requests', 'cost_validated_by')) {
                $table->foreignId('cost_validated_by')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('maintenance_requests', 'cost_validated_at')) {
                $table->timestamp('cost_validated_at')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'cost_validation_note')) {
                $table->text('cost_validation_note')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'cost_revision_note')) {
                $table->text('cost_revision_note')->nullable();
            }
            if (! Schema::hasColumn('maintenance_requests', 'inspection_submitted_at')) {
                $table->timestamp('inspection_submitted_at')->nullable();
            }
        });

        if (! Schema::hasTable('maintenance_request_sparepart_estimates')) {
            Schema::create('maintenance_request_sparepart_estimates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('maintenance_request_id')->constrained('maintenance_requests', 'id', 'mreq_sp_est_req_fk')->cascadeOnDelete();
                $table->foreignId('sparepart_id')->nullable()->constrained('spareparts', 'id', 'mreq_sp_est_part_fk')->nullOnDelete();
                $table->string('part_name', 180);
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 14, 2)->default(0);
                $table->decimal('subtotal', 14, 2)->default(0);
                $table->boolean('price_verified')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_request_sparepart_estimates');

        Schema::table('maintenance_requests', function (Blueprint $table) {
            foreach (['reported_by', 'cost_validated_by'] as $column) {
                if (Schema::hasColumn('maintenance_requests', $column)) {
                    $table->dropConstrainedForeignId($column);
                }
            }

            foreach ([
                'incident_at', 'equipment_condition', 'inspection_findings', 'root_cause',
                'recommended_action', 'estimated_labor_cost', 'additional_cost',
                'estimated_total_cost', 'cost_validated_at', 'cost_validation_note',
                'cost_revision_note', 'inspection_submitted_at',
            ] as $column) {
                if (Schema::hasColumn('maintenance_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

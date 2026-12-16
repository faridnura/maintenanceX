<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (!Schema::hasColumn('equipment', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('description');
            }
        });

        if (!Schema::hasTable('equipment_documents')) {
            Schema::create('equipment_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
                $table->string('title', 255);
                $table->string('original_name');
                $table->string('file_path');
                $table->unsignedBigInteger('file_size')->default(0);
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['equipment_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_documents');
        Schema::table('equipment', function (Blueprint $table) {
            if (Schema::hasColumn('equipment', 'photo_path')) $table->dropColumn('photo_path');
        });
    }
};

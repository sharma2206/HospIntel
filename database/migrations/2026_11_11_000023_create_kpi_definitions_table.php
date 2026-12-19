<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kpi_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 140);
            $table->string('code', 80);
            $table->text('description')->nullable();
            $table->string('unit', 30)->default('number');
            $table->string('aggregation_method', 30)->default('sum');
            $table->string('visualization_type', 30)->default('kpi_card');
            $table->string('data_source_type', 30)->default('internal');
            $table->boolean('is_higher_better')->default(true);
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['tenant_id', 'code'], 'kpi_definitions_tenant_code_unique');
            $table->index(['tenant_id', 'kpi_category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_definitions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kpi_definition_id')->constrained()->cascadeOnDelete();
            $table->string('period_type', 20); // daily, monthly, quarterly, yearly
            $table->date('period_start');
            $table->date('period_end');
            $table->string('scope_key', 120)->default('tenant'); // tenant, unit:{id}, department:{id}, facility:{id}
            $table->decimal('target_value', 18, 4);
            $table->char('currency', 3)->nullable();
            $table->string('status', 20)->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['tenant_id', 'kpi_definition_id', 'period_type', 'period_start', 'scope_key'], 'performance_targets_scope_unique');
            $table->index(['tenant_id', 'period_start', 'period_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_targets');
    }
};

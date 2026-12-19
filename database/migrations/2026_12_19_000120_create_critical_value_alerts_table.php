<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('critical_value_alerts', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_result_version_id');
            $table->foreign(['tenant_id', 'lab_result_version_id'], 'fk_110_lab_result_version_id')->references(['tenant_id', 'id'])->on('lab_result_versions')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_result_version_id'], 'ix_110_lab_result_version_id');
            $table->foreignId('critical_value_rule_id');
            $table->foreign(['tenant_id', 'critical_value_rule_id'], 'fk_110_critical_value_rule_id')->references(['tenant_id', 'id'])->on('critical_value_rules')->restrictOnDelete();
            $table->index(['tenant_id', 'critical_value_rule_id'], 'ix_110_critical_value_rule_id');
            $table->string('status', 191);
            $table->dateTime('acknowledged_at')->nullable();
            $table->index(['tenant_id', 'status'], 'ix_110_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('critical_value_alerts');
    }
};

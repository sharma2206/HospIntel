<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tariff_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('tariff_plan_id');
            $table->foreign(['tenant_id', 'tariff_plan_id'], 'fk_16_tariff_plan_id')->references(['tenant_id', 'id'])->on('tariff_plans')->restrictOnDelete();
            $table->index(['tenant_id', 'tariff_plan_id'], 'ix_16_tariff_plan_id');
            $table->foreignId('service_id');
            $table->foreign(['tenant_id', 'service_id'], 'fk_16_service_id')->references(['tenant_id', 'id'])->on('services')->restrictOnDelete();
            $table->index(['tenant_id', 'service_id'], 'ix_16_service_id');
            $table->decimal('price', 18, 4);
            $table->dateTime('effective_from');
            $table->dateTime('effective_until')->nullable();
            $table->unique(['tenant_id', 'tariff_plan_id', 'service_id', 'effective_from'], 'uq_16_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tariff_items');
    }
};

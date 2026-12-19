<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_order_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('clinical_order_id');
            $table->foreign(['tenant_id', 'clinical_order_id'], 'fk_44_clinical_order_id')->references(['tenant_id', 'id'])->on('clinical_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'clinical_order_id'], 'ix_44_clinical_order_id');
            $table->foreignId('service_id');
            $table->foreign(['tenant_id', 'service_id'], 'fk_44_service_id')->references(['tenant_id', 'id'])->on('services')->restrictOnDelete();
            $table->index(['tenant_id', 'service_id'], 'ix_44_service_id');
            $table->string('status', 191);
            $table->text('instructions')->nullable();
            $table->index(['tenant_id', 'status'], 'ix_44_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_order_items');
    }
};

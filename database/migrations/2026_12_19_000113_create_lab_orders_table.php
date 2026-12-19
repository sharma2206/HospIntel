<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_103_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_103_encounter_id');
            $table->foreignId('clinical_order_id')->nullable();
            $table->foreign(['tenant_id', 'clinical_order_id'], 'fk_103_clinical_order_id')->references(['tenant_id', 'id'])->on('clinical_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'clinical_order_id'], 'ix_103_clinical_order_id');
            $table->string('status', 191);
            $table->dateTime('ordered_at');
            $table->index(['tenant_id', 'status'], 'ix_103_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_orders');
    }
};

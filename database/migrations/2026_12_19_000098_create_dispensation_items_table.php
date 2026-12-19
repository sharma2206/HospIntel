<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispensation_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('dispensation_id');
            $table->foreign(['tenant_id', 'dispensation_id'], 'fk_88_dispensation_id')->references(['tenant_id', 'id'])->on('dispensations')->restrictOnDelete();
            $table->index(['tenant_id', 'dispensation_id'], 'ix_88_dispensation_id');
            $table->foreignId('prescription_item_id');
            $table->foreign(['tenant_id', 'prescription_item_id'], 'fk_88_prescription_item_id')->references(['tenant_id', 'id'])->on('prescription_items')->restrictOnDelete();
            $table->index(['tenant_id', 'prescription_item_id'], 'ix_88_prescription_item_id');
            $table->foreignId('medicine_batch_id');
            $table->foreign(['tenant_id', 'medicine_batch_id'], 'fk_88_medicine_batch_id')->references(['tenant_id', 'id'])->on('medicine_batches')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_batch_id'], 'ix_88_medicine_batch_id');
            $table->decimal('quantity', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispensation_items');
    }
};

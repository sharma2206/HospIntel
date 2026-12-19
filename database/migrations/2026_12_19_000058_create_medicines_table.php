<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('item_id');
            $table->foreign(['tenant_id', 'item_id'], 'fk_48_item_id')->references(['tenant_id', 'id'])->on('items')->restrictOnDelete();
            $table->index(['tenant_id', 'item_id'], 'ix_48_item_id');
            $table->foreignId('medicine_generic_id');
            $table->foreign(['tenant_id', 'medicine_generic_id'], 'fk_48_medicine_generic_id')->references(['tenant_id', 'id'])->on('medicine_generics')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_generic_id'], 'ix_48_medicine_generic_id');
            $table->string('strength', 191);
            $table->string('dosage_form', 191);
            $table->unique(['tenant_id', 'item_id'], 'uq_48_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};

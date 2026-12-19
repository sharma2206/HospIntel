<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('item_category_id');
            $table->foreign(['tenant_id', 'item_category_id'], 'fk_46_item_category_id')->references(['tenant_id', 'id'])->on('item_categories')->restrictOnDelete();
            $table->index(['tenant_id', 'item_category_id'], 'ix_46_item_category_id');
            $table->foreignId('unit_of_measure_id');
            $table->foreign(['tenant_id', 'unit_of_measure_id'], 'fk_46_unit_of_measure_id')->references(['tenant_id', 'id'])->on('units_of_measure')->restrictOnDelete();
            $table->index(['tenant_id', 'unit_of_measure_id'], 'ix_46_unit_of_measure_id');
            $table->string('code', 191);
            $table->string('name', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'code'], 'uq_46_0');
            $table->index(['tenant_id', 'status'], 'ix_46_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

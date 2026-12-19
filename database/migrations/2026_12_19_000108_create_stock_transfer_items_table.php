<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('stock_transfer_id');
            $table->foreign(['tenant_id', 'stock_transfer_id'], 'fk_98_stock_transfer_id')->references(['tenant_id', 'id'])->on('stock_transfers')->restrictOnDelete();
            $table->index(['tenant_id', 'stock_transfer_id'], 'ix_98_stock_transfer_id');
            $table->foreignId('item_id');
            $table->foreign(['tenant_id', 'item_id'], 'fk_98_item_id')->references(['tenant_id', 'id'])->on('items')->restrictOnDelete();
            $table->index(['tenant_id', 'item_id'], 'ix_98_item_id');
            $table->foreignId('medicine_batch_id')->nullable();
            $table->foreign(['tenant_id', 'medicine_batch_id'], 'fk_98_medicine_batch_id')->references(['tenant_id', 'id'])->on('medicine_batches')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_batch_id'], 'ix_98_medicine_batch_id');
            $table->decimal('quantity', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfer_items');
    }
};

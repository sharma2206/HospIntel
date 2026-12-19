<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('store_id');
            $table->foreign(['tenant_id', 'store_id'], 'fk_83_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'store_id'], 'ix_83_store_id');
            $table->foreignId('item_id');
            $table->foreign(['tenant_id', 'item_id'], 'fk_83_item_id')->references(['tenant_id', 'id'])->on('items')->restrictOnDelete();
            $table->index(['tenant_id', 'item_id'], 'ix_83_item_id');
            $table->decimal('quantity', 18, 4);
            $table->foreignId('medicine_batch_id')->nullable();
            $table->foreign(['tenant_id', 'medicine_batch_id'])->references(['tenant_id', 'id'])->on('medicine_batches')->restrictOnDelete();
            $table->unsignedBigInteger('batch_key')->storedAs('COALESCE(medicine_batch_id, 0)');
            $table->unique(['tenant_id', 'store_id', 'item_id', 'batch_key'], 'uq_83_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_balances');
    }
};

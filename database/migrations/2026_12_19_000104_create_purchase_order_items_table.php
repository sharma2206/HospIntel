<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('purchase_order_id');
            $table->foreign(['tenant_id', 'purchase_order_id'], 'fk_94_purchase_order_id')->references(['tenant_id', 'id'])->on('purchase_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'purchase_order_id'], 'ix_94_purchase_order_id');
            $table->foreignId('item_id');
            $table->foreign(['tenant_id', 'item_id'], 'fk_94_item_id')->references(['tenant_id', 'id'])->on('items')->restrictOnDelete();
            $table->index(['tenant_id', 'item_id'], 'ix_94_item_id');
            $table->decimal('quantity', 18, 4);
            $table->decimal('unit_price', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};

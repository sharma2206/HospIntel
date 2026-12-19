<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('goods_receipt_id');
            $table->foreign(['tenant_id', 'goods_receipt_id'], 'fk_96_goods_receipt_id')->references(['tenant_id', 'id'])->on('goods_receipts')->restrictOnDelete();
            $table->index(['tenant_id', 'goods_receipt_id'], 'ix_96_goods_receipt_id');
            $table->foreignId('purchase_order_item_id');
            $table->foreign(['tenant_id', 'purchase_order_item_id'], 'fk_96_purchase_order_item_id')->references(['tenant_id', 'id'])->on('purchase_order_items')->restrictOnDelete();
            $table->index(['tenant_id', 'purchase_order_item_id'], 'ix_96_purchase_order_item_id');
            $table->foreignId('medicine_batch_id')->nullable();
            $table->foreign(['tenant_id', 'medicine_batch_id'], 'fk_96_medicine_batch_id')->references(['tenant_id', 'id'])->on('medicine_batches')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_batch_id'], 'ix_96_medicine_batch_id');
            $table->decimal('quantity', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_items');
    }
};

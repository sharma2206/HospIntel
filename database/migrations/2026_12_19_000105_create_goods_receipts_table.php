<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('purchase_order_id');
            $table->foreign(['tenant_id', 'purchase_order_id'], 'fk_95_purchase_order_id')->references(['tenant_id', 'id'])->on('purchase_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'purchase_order_id'], 'ix_95_purchase_order_id');
            $table->foreignId('store_id');
            $table->foreign(['tenant_id', 'store_id'], 'fk_95_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'store_id'], 'ix_95_store_id');
            $table->foreignId('received_by');
            $table->foreign(['tenant_id', 'received_by'], 'fk_95_received_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'received_by'], 'ix_95_received_by');
            $table->string('number', 191);
            $table->dateTime('received_at');
            $table->unique(['tenant_id', 'number'], 'uq_95_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipts');
    }
};

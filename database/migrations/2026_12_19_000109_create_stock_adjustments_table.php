<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('store_id');
            $table->foreign(['tenant_id', 'store_id'], 'fk_99_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'store_id'], 'ix_99_store_id');
            $table->foreignId('item_id');
            $table->foreign(['tenant_id', 'item_id'], 'fk_99_item_id')->references(['tenant_id', 'id'])->on('items')->restrictOnDelete();
            $table->index(['tenant_id', 'item_id'], 'ix_99_item_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_99_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_99_actor_id');
            $table->decimal('quantity', 18, 4);
            $table->text('reason');
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_99_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};

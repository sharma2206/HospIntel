<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_returns', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('dispensation_item_id');
            $table->foreign(['tenant_id', 'dispensation_item_id'], 'fk_89_dispensation_item_id')->references(['tenant_id', 'id'])->on('dispensation_items')->restrictOnDelete();
            $table->index(['tenant_id', 'dispensation_item_id'], 'ix_89_dispensation_item_id');
            $table->foreignId('received_by');
            $table->foreign(['tenant_id', 'received_by'], 'fk_89_received_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'received_by'], 'ix_89_received_by');
            $table->decimal('quantity', 18, 4);
            $table->text('reason');
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_89_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_returns');
    }
};

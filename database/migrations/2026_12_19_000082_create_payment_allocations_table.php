<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('payment_id');
            $table->foreign(['tenant_id', 'payment_id'], 'fk_72_payment_id')->references(['tenant_id', 'id'])->on('payments')->restrictOnDelete();
            $table->index(['tenant_id', 'payment_id'], 'ix_72_payment_id');
            $table->foreignId('invoice_id');
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_72_invoice_id')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_id'], 'ix_72_invoice_id');
            $table->decimal('amount', 18, 4);
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_72_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_allocations');
    }
};

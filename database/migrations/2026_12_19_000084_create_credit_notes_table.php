<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('invoice_id');
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_74_invoice_id')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_id'], 'ix_74_invoice_id');
            $table->string('number', 191);
            $table->decimal('amount', 18, 4);
            $table->text('reason');
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'number'], 'uq_74_0');
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_74_1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_notes');
    }
};

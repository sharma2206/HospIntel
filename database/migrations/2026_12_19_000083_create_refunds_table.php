<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('payment_id');
            $table->foreign(['tenant_id', 'payment_id'], 'fk_73_payment_id')->references(['tenant_id', 'id'])->on('payments')->restrictOnDelete();
            $table->index(['tenant_id', 'payment_id'], 'ix_73_payment_id');
            $table->foreignId('approved_by');
            $table->foreign(['tenant_id', 'approved_by'], 'fk_73_approved_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'approved_by'], 'ix_73_approved_by');
            $table->decimal('amount', 18, 4);
            $table->text('reason');
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_73_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};

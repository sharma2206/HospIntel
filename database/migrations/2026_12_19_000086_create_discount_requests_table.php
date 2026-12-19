<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_requests', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('invoice_id');
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_76_invoice_id')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_id'], 'ix_76_invoice_id');
            $table->foreignId('requested_by');
            $table->foreign(['tenant_id', 'requested_by'], 'fk_76_requested_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'requested_by'], 'ix_76_requested_by');
            $table->decimal('amount', 18, 4);
            $table->text('reason');
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_76_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_requests');
    }
};

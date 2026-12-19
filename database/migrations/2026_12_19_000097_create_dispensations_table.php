<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispensations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('prescription_id');
            $table->foreign(['tenant_id', 'prescription_id'], 'fk_87_prescription_id')->references(['tenant_id', 'id'])->on('prescriptions')->restrictOnDelete();
            $table->index(['tenant_id', 'prescription_id'], 'ix_87_prescription_id');
            $table->foreignId('store_id');
            $table->foreign(['tenant_id', 'store_id'], 'fk_87_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'store_id'], 'ix_87_store_id');
            $table->foreignId('dispensed_by');
            $table->foreign(['tenant_id', 'dispensed_by'], 'fk_87_dispensed_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'dispensed_by'], 'ix_87_dispensed_by');
            $table->string('status', 191);
            $table->string('idempotency_key', 191);
            $table->dateTime('dispensed_at');
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_87_0');
            $table->index(['tenant_id', 'status'], 'ix_87_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispensations');
    }
};

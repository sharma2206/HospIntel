<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_71_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_71_facility_id');
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_71_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_71_patient_id');
            $table->foreignId('payment_method_id');
            $table->foreign(['tenant_id', 'payment_method_id'], 'fk_71_payment_method_id')->references(['tenant_id', 'id'])->on('payment_methods')->restrictOnDelete();
            $table->index(['tenant_id', 'payment_method_id'], 'ix_71_payment_method_id');
            $table->foreignId('cashier_session_id')->nullable();
            $table->foreign(['tenant_id', 'cashier_session_id'], 'fk_71_cashier_session_id')->references(['tenant_id', 'id'])->on('cashier_sessions')->restrictOnDelete();
            $table->index(['tenant_id', 'cashier_session_id'], 'ix_71_cashier_session_id');
            $table->decimal('amount', 18, 4);
            $table->string('currency', 191);
            $table->string('reference', 191)->nullable();
            $table->dateTime('paid_at');
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_71_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

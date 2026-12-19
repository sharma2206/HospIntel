<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_66_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_66_facility_id');
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_66_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_66_patient_id');
            $table->foreignId('encounter_id')->nullable();
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_66_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_66_encounter_id');
            $table->string('number', 191);
            $table->string('status', 191);
            $table->string('currency', 191);
            $table->decimal('total', 18, 4);
            $table->string('idempotency_key', 191);
            $table->unique(['tenant_id', 'facility_id', 'number'], 'uq_66_0');
            $table->unique(['tenant_id', 'idempotency_key'], 'uq_66_1');
            $table->index(['tenant_id', 'status'], 'ix_66_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

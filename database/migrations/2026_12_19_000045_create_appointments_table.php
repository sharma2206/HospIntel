<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_35_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_35_facility_id');
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_35_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_35_patient_id');
            $table->foreignId('doctor_id');
            $table->foreign(['tenant_id', 'doctor_id'], 'fk_35_doctor_id')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->index(['tenant_id', 'doctor_id'], 'ix_35_doctor_id');
            $table->foreignId('appointment_slot_id');
            $table->foreign(['tenant_id', 'appointment_slot_id'], 'fk_35_appointment_slot_id')->references(['tenant_id', 'id'])->on('appointment_slots')->restrictOnDelete();
            $table->index(['tenant_id', 'appointment_slot_id'], 'ix_35_appointment_slot_id');
            $table->string('status', 191);
            $table->text('reason')->nullable();
            $table->dateTime('booked_at');
            $table->index(['tenant_id', 'status'], 'ix_35_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

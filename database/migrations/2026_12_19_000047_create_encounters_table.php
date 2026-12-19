<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encounters', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_37_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_37_facility_id');
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_37_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_37_patient_id');
            $table->foreignId('doctor_id');
            $table->foreign(['tenant_id', 'doctor_id'], 'fk_37_doctor_id')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->index(['tenant_id', 'doctor_id'], 'ix_37_doctor_id');
            $table->foreignId('department_id');
            $table->foreign(['tenant_id', 'department_id'], 'fk_37_department_id')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->index(['tenant_id', 'department_id'], 'ix_37_department_id');
            $table->foreignId('appointment_id')->nullable();
            $table->foreign(['tenant_id', 'appointment_id'], 'fk_37_appointment_id')->references(['tenant_id', 'id'])->on('appointments')->restrictOnDelete();
            $table->index(['tenant_id', 'appointment_id'], 'ix_37_appointment_id');
            $table->string('type', 191);
            $table->string('status', 191);
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();
            $table->index(['tenant_id', 'status'], 'ix_37_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encounters');
    }
};

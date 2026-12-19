<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practitioner_schedules', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('doctor_id');
            $table->foreign(['tenant_id', 'doctor_id'], 'fk_12_doctor_id')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->index(['tenant_id', 'doctor_id'], 'ix_12_doctor_id');
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_12_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_12_facility_id');
            $table->foreignId('department_id');
            $table->foreign(['tenant_id', 'department_id'], 'fk_12_department_id')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->index(['tenant_id', 'department_id'], 'ix_12_department_id');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedBigInteger('slot_minutes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practitioner_schedules');
    }
};

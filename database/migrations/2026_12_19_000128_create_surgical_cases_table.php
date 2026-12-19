<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surgical_cases', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('operation_theatre_id');
            $table->foreign(['tenant_id', 'operation_theatre_id'], 'fk_118_operation_theatre_id')->references(['tenant_id', 'id'])->on('operation_theatres')->restrictOnDelete();
            $table->index(['tenant_id', 'operation_theatre_id'], 'ix_118_operation_theatre_id');
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_118_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_118_encounter_id');
            $table->foreignId('doctor_id');
            $table->foreign(['tenant_id', 'doctor_id'], 'fk_118_doctor_id')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->index(['tenant_id', 'doctor_id'], 'ix_118_doctor_id');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_118_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surgical_cases');
    }
};

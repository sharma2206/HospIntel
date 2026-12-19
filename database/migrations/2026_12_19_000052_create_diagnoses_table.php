<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_42_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_42_encounter_id');
            $table->foreignId('diagnosis_code_id');
            $table->foreign(['tenant_id', 'diagnosis_code_id'], 'fk_42_diagnosis_code_id')->references(['tenant_id', 'id'])->on('diagnosis_codes')->restrictOnDelete();
            $table->index(['tenant_id', 'diagnosis_code_id'], 'ix_42_diagnosis_code_id');
            $table->string('type', 191);
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_42_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};

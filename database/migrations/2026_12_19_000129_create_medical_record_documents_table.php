<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_record_documents', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_119_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_119_patient_id');
            $table->foreignId('encounter_id')->nullable();
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_119_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_119_encounter_id');
            $table->string('storage_reference', 191);
            $table->string('content_hash', 191);
            $table->string('type', 191);
            $table->unsignedBigInteger('version');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_record_documents');
    }
};

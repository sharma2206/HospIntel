<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_identifiers', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_28_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_28_patient_id');
            $table->string('type', 191);
            $table->string('value', 191);
            $table->unique(['tenant_id', 'type', 'value'], 'uq_28_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_identifiers');
    }
};

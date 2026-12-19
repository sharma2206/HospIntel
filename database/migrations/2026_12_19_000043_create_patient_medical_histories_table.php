<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_medical_histories', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_33_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_33_patient_id');
            $table->string('condition', 191);
            $table->text('details')->nullable();
            $table->dateTime('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_medical_histories');
    }
};

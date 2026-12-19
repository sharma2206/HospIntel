<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_consents', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('patient_id');
            $table->foreign(['tenant_id', 'patient_id'], 'fk_31_patient_id')->references(['tenant_id', 'id'])->on('patients')->restrictOnDelete();
            $table->index(['tenant_id', 'patient_id'], 'ix_31_patient_id');
            $table->string('purpose', 191);
            $table->string('status', 191);
            $table->dateTime('recorded_at');
            $table->dateTime('expires_at')->nullable();
            $table->index(['tenant_id', 'status'], 'ix_31_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_consents');
    }
};

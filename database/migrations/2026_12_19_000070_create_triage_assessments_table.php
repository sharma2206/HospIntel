<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('triage_assessments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('emergency_encounter_id');
            $table->foreign(['tenant_id', 'emergency_encounter_id'], 'fk_60_emergency_encounter_id')->references(['tenant_id', 'id'])->on('emergency_encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'emergency_encounter_id'], 'ix_60_emergency_encounter_id');
            $table->foreignId('assessed_by');
            $table->foreign(['tenant_id', 'assessed_by'], 'fk_60_assessed_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'assessed_by'], 'ix_60_assessed_by');
            $table->unsignedBigInteger('acuity');
            $table->text('observations');
            $table->dateTime('assessed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('triage_assessments');
    }
};

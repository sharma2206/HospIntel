<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_slots', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('practitioner_schedule_id');
            $table->foreign(['tenant_id', 'practitioner_schedule_id'], 'fk_34_practitioner_schedule_id')->references(['tenant_id', 'id'])->on('practitioner_schedules')->restrictOnDelete();
            $table->index(['tenant_id', 'practitioner_schedule_id'], 'ix_34_practitioner_schedule_id');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedBigInteger('capacity');
            $table->unique(['tenant_id', 'practitioner_schedule_id', 'starts_at'], 'uq_34_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_slots');
    }
};

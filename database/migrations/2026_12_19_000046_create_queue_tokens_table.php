<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_tokens', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_36_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_36_facility_id');
            $table->foreignId('appointment_id');
            $table->foreign(['tenant_id', 'appointment_id'], 'fk_36_appointment_id')->references(['tenant_id', 'id'])->on('appointments')->restrictOnDelete();
            $table->index(['tenant_id', 'appointment_id'], 'ix_36_appointment_id');
            $table->string('token_number', 191);
            $table->string('status', 191);
            $table->dateTime('issued_at');
            $table->index(['tenant_id', 'status'], 'ix_36_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_tokens');
    }
};

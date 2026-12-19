<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_49_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_49_encounter_id');
            $table->foreignId('prescribed_by');
            $table->foreign(['tenant_id', 'prescribed_by'], 'fk_49_prescribed_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'prescribed_by'], 'ix_49_prescribed_by');
            $table->string('status', 191);
            $table->dateTime('prescribed_at');
            $table->index(['tenant_id', 'status'], 'ix_49_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_39_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_39_encounter_id');
            $table->foreignId('recorded_by');
            $table->foreign(['tenant_id', 'recorded_by'], 'fk_39_recorded_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'recorded_by'], 'ix_39_recorded_by');
            $table->string('type', 191);
            $table->decimal('value', 18, 4);
            $table->string('unit', 191);
            $table->dateTime('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vital_signs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radiology_orders', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_112_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_112_encounter_id');
            $table->foreignId('service_id');
            $table->foreign(['tenant_id', 'service_id'], 'fk_112_service_id')->references(['tenant_id', 'id'])->on('services')->restrictOnDelete();
            $table->index(['tenant_id', 'service_id'], 'ix_112_service_id');
            $table->string('status', 191);
            $table->dateTime('ordered_at');
            $table->index(['tenant_id', 'status'], 'ix_112_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radiology_orders');
    }
};

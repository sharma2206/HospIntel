<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_27_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_27_facility_id');
            $table->string('uhid', 191);
            $table->string('given_name', 191);
            $table->string('family_name', 191)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('sex', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'uhid'], 'uq_27_0');
            $table->index(['tenant_id', 'status'], 'ix_27_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

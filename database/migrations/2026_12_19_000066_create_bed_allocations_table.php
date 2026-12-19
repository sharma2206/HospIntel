<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bed_allocations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_56_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_56_admission_id');
            $table->foreignId('bed_id');
            $table->foreign(['tenant_id', 'bed_id'], 'fk_56_bed_id')->references(['tenant_id', 'id'])->on('beds')->restrictOnDelete();
            $table->index(['tenant_id', 'bed_id'], 'ix_56_bed_id');
            $table->dateTime('allocated_at');
            $table->dateTime('released_at')->nullable();
            $table->unsignedBigInteger('active_bed_id')->nullable()->storedAs('CASE WHEN released_at IS NULL THEN bed_id ELSE NULL END');
            $table->unsignedBigInteger('active_admission_id')->nullable()->storedAs('CASE WHEN released_at IS NULL THEN admission_id ELSE NULL END');
            $table->unique(['tenant_id', 'active_bed_id']);
            $table->unique(['tenant_id', 'active_admission_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bed_allocations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_reference_ranges', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_test_parameter_id');
            $table->foreign(['tenant_id', 'lab_test_parameter_id'], 'fk_102_lab_test_parameter_id')->references(['tenant_id', 'id'])->on('lab_test_parameters')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_test_parameter_id'], 'ix_102_lab_test_parameter_id');
            $table->string('sex', 191)->nullable();
            $table->unsignedBigInteger('min_age_days')->nullable();
            $table->unsignedBigInteger('max_age_days')->nullable();
            $table->decimal('lower_bound', 18, 4)->nullable();
            $table->decimal('upper_bound', 18, 4)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_reference_ranges');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nursing_assessments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_61_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_61_admission_id');
            $table->foreignId('nurse_id');
            $table->foreign(['tenant_id', 'nurse_id'], 'fk_61_nurse_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'nurse_id'], 'ix_61_nurse_id');
            $table->text('assessment');
            $table->dateTime('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nursing_assessments');
    }
};

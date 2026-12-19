<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discharge_summaries', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_65_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_65_admission_id');
            $table->foreignId('author_id');
            $table->foreign(['tenant_id', 'author_id'], 'fk_65_author_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'author_id'], 'ix_65_author_id');
            $table->unsignedBigInteger('version');
            $table->text('body');
            $table->dateTime('signed_at')->nullable();
            $table->unique(['tenant_id', 'admission_id', 'version'], 'uq_65_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discharge_summaries');
    }
};

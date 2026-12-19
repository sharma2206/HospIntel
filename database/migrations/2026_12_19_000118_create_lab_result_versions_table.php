<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_result_versions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_result_id');
            $table->foreign(['tenant_id', 'lab_result_id'], 'fk_108_lab_result_id')->references(['tenant_id', 'id'])->on('lab_results')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_result_id'], 'ix_108_lab_result_id');
            $table->foreignId('author_id');
            $table->foreign(['tenant_id', 'author_id'], 'fk_108_author_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'author_id'], 'ix_108_author_id');
            $table->unsignedBigInteger('version');
            $table->text('value');
            $table->dateTime('signed_at')->nullable();
            $table->unique(['tenant_id', 'lab_result_id', 'version'], 'uq_108_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_result_versions');
    }
};

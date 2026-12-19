<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_note_versions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('clinical_note_id');
            $table->foreign(['tenant_id', 'clinical_note_id'], 'fk_41_clinical_note_id')->references(['tenant_id', 'id'])->on('clinical_notes')->restrictOnDelete();
            $table->index(['tenant_id', 'clinical_note_id'], 'ix_41_clinical_note_id');
            $table->foreignId('author_id');
            $table->foreign(['tenant_id', 'author_id'], 'fk_41_author_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'author_id'], 'ix_41_author_id');
            $table->unsignedBigInteger('version');
            $table->text('body');
            $table->dateTime('signed_at')->nullable();
            $table->unique(['tenant_id', 'clinical_note_id', 'version'], 'uq_41_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_note_versions');
    }
};

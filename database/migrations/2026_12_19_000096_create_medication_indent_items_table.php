<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medication_indent_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('medication_indent_id');
            $table->foreign(['tenant_id', 'medication_indent_id'], 'fk_86_medication_indent_id')->references(['tenant_id', 'id'])->on('medication_indents')->restrictOnDelete();
            $table->index(['tenant_id', 'medication_indent_id'], 'ix_86_medication_indent_id');
            $table->foreignId('medicine_id');
            $table->foreign(['tenant_id', 'medicine_id'], 'fk_86_medicine_id')->references(['tenant_id', 'id'])->on('medicines')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_id'], 'ix_86_medicine_id');
            $table->decimal('quantity', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_indent_items');
    }
};

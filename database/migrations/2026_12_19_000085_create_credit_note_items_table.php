<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_note_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('credit_note_id');
            $table->foreign(['tenant_id', 'credit_note_id'], 'fk_75_credit_note_id')->references(['tenant_id', 'id'])->on('credit_notes')->restrictOnDelete();
            $table->index(['tenant_id', 'credit_note_id'], 'ix_75_credit_note_id');
            $table->foreignId('invoice_item_id');
            $table->foreign(['tenant_id', 'invoice_item_id'], 'fk_75_invoice_item_id')->references(['tenant_id', 'id'])->on('invoice_items')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_item_id'], 'ix_75_invoice_item_id');
            $table->decimal('amount', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_note_items');
    }
};

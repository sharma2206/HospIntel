<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('insurance_claim_id');
            $table->foreign(['tenant_id', 'insurance_claim_id'], 'fk_80_insurance_claim_id')->references(['tenant_id', 'id'])->on('insurance_claims')->restrictOnDelete();
            $table->index(['tenant_id', 'insurance_claim_id'], 'ix_80_insurance_claim_id');
            $table->foreignId('invoice_item_id');
            $table->foreign(['tenant_id', 'invoice_item_id'], 'fk_80_invoice_item_id')->references(['tenant_id', 'id'])->on('invoice_items')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_item_id'], 'ix_80_invoice_item_id');
            $table->decimal('claimed_amount', 18, 4);
            $table->decimal('approved_amount', 18, 4)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_items');
    }
};

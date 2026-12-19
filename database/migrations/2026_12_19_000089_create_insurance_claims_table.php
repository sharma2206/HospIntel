<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('invoice_id');
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_79_invoice_id')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->index(['tenant_id', 'invoice_id'], 'ix_79_invoice_id');
            $table->foreignId('insurance_company_id');
            $table->foreign(['tenant_id', 'insurance_company_id'], 'fk_79_insurance_company_id')->references(['tenant_id', 'id'])->on('insurance_companies')->restrictOnDelete();
            $table->index(['tenant_id', 'insurance_company_id'], 'ix_79_insurance_company_id');
            $table->string('claim_number', 191);
            $table->string('status', 191);
            $table->decimal('amount', 18, 4);
            $table->unique(['tenant_id', 'claim_number'], 'uq_79_0');
            $table->index(['tenant_id', 'status'], 'ix_79_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_claims');
    }
};

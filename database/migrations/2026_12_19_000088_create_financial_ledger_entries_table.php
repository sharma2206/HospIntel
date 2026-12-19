<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_78_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_78_facility_id');
            $table->string('transaction_id', 191);
            $table->string('account_code', 191);
            $table->decimal('debit', 18, 4);
            $table->decimal('credit', 18, 4);
            $table->string('currency', 191);
            $table->dateTime('posted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_ledger_entries');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('from_store_id');
            $table->foreign(['tenant_id', 'from_store_id'], 'fk_97_from_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'from_store_id'], 'ix_97_from_store_id');
            $table->foreignId('to_store_id');
            $table->foreign(['tenant_id', 'to_store_id'], 'fk_97_to_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'to_store_id'], 'ix_97_to_store_id');
            $table->string('number', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'number'], 'uq_97_0');
            $table->index(['tenant_id', 'status'], 'ix_97_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};

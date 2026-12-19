<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specimens', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_order_item_id');
            $table->foreign(['tenant_id', 'lab_order_item_id'], 'fk_105_lab_order_item_id')->references(['tenant_id', 'id'])->on('lab_order_items')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_order_item_id'], 'ix_105_lab_order_item_id');
            $table->string('barcode', 191);
            $table->string('type', 191);
            $table->string('status', 191);
            $table->dateTime('collected_at')->nullable();
            $table->unique(['tenant_id', 'barcode'], 'uq_105_0');
            $table->index(['tenant_id', 'status'], 'ix_105_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specimens');
    }
};

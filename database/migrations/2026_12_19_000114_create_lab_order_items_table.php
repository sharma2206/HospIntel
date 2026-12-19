<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_order_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_order_id');
            $table->foreign(['tenant_id', 'lab_order_id'], 'fk_104_lab_order_id')->references(['tenant_id', 'id'])->on('lab_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_order_id'], 'ix_104_lab_order_id');
            $table->foreignId('lab_test_id');
            $table->foreign(['tenant_id', 'lab_test_id'], 'fk_104_lab_test_id')->references(['tenant_id', 'id'])->on('lab_tests')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_test_id'], 'ix_104_lab_test_id');
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_104_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_order_items');
    }
};

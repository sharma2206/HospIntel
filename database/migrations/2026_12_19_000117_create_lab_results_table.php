<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('lab_order_item_id');
            $table->foreign(['tenant_id', 'lab_order_item_id'], 'fk_107_lab_order_item_id')->references(['tenant_id', 'id'])->on('lab_order_items')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_order_item_id'], 'ix_107_lab_order_item_id');
            $table->foreignId('lab_test_parameter_id');
            $table->foreign(['tenant_id', 'lab_test_parameter_id'], 'fk_107_lab_test_parameter_id')->references(['tenant_id', 'id'])->on('lab_test_parameters')->restrictOnDelete();
            $table->index(['tenant_id', 'lab_test_parameter_id'], 'ix_107_lab_test_parameter_id');
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_107_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};

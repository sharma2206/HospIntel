<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radiology_reports', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('radiology_order_id');
            $table->foreign(['tenant_id', 'radiology_order_id'], 'fk_114_radiology_order_id')->references(['tenant_id', 'id'])->on('radiology_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'radiology_order_id'], 'ix_114_radiology_order_id');
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_114_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radiology_reports');
    }
};

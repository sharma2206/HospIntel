<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_93_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_93_facility_id');
            $table->foreignId('vendor_id');
            $table->foreign(['tenant_id', 'vendor_id'], 'fk_93_vendor_id')->references(['tenant_id', 'id'])->on('vendors')->restrictOnDelete();
            $table->index(['tenant_id', 'vendor_id'], 'ix_93_vendor_id');
            $table->foreignId('purchase_request_id')->nullable();
            $table->foreign(['tenant_id', 'purchase_request_id'], 'fk_93_purchase_request_id')->references(['tenant_id', 'id'])->on('purchase_requests')->restrictOnDelete();
            $table->index(['tenant_id', 'purchase_request_id'], 'ix_93_purchase_request_id');
            $table->string('number', 191);
            $table->string('status', 191);
            $table->string('currency', 191);
            $table->unique(['tenant_id', 'number'], 'uq_93_0');
            $table->index(['tenant_id', 'status'], 'ix_93_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};

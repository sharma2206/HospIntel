<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('package_id');
            $table->foreign(['tenant_id', 'package_id'], 'fk_18_package_id')->references(['tenant_id', 'id'])->on('packages')->restrictOnDelete();
            $table->index(['tenant_id', 'package_id'], 'ix_18_package_id');
            $table->foreignId('service_id');
            $table->foreign(['tenant_id', 'service_id'], 'fk_18_service_id')->references(['tenant_id', 'id'])->on('services')->restrictOnDelete();
            $table->index(['tenant_id', 'service_id'], 'ix_18_service_id');
            $table->unsignedBigInteger('quantity');
            $table->unique(['tenant_id', 'package_id', 'service_id'], 'uq_18_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_items');
    }
};

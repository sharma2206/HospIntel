<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('service_category_id');
            $table->foreign(['tenant_id', 'service_category_id'], 'fk_14_service_category_id')->references(['tenant_id', 'id'])->on('service_categories')->restrictOnDelete();
            $table->index(['tenant_id', 'service_category_id'], 'ix_14_service_category_id');
            $table->foreignId('department_id');
            $table->foreign(['tenant_id', 'department_id'], 'fk_14_department_id')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->index(['tenant_id', 'department_id'], 'ix_14_department_id');
            $table->string('code', 191);
            $table->string('name', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'code'], 'uq_14_0');
            $table->index(['tenant_id', 'status'], 'ix_14_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

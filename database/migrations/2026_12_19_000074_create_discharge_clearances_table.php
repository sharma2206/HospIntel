<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discharge_clearances', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('discharge_request_id');
            $table->foreign(['tenant_id', 'discharge_request_id'], 'fk_64_discharge_request_id')->references(['tenant_id', 'id'])->on('discharge_requests')->restrictOnDelete();
            $table->index(['tenant_id', 'discharge_request_id'], 'ix_64_discharge_request_id');
            $table->foreignId('department_id');
            $table->foreign(['tenant_id', 'department_id'], 'fk_64_department_id')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->index(['tenant_id', 'department_id'], 'ix_64_department_id');
            $table->foreignId('cleared_by')->nullable();
            $table->foreign(['tenant_id', 'cleared_by'], 'fk_64_cleared_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'cleared_by'], 'ix_64_cleared_by');
            $table->string('status', 191);
            $table->dateTime('cleared_at')->nullable();
            $table->unique(['tenant_id', 'discharge_request_id', 'department_id'], 'uq_64_0');
            $table->index(['tenant_id', 'status'], 'ix_64_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discharge_clearances');
    }
};

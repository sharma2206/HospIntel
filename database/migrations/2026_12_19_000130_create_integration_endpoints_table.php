<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integration_endpoints', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->string('code', 191);
            $table->string('name', 191);
            $table->string('status', 191);
            $table->json('configuration');
            $table->unique(['tenant_id', 'code'], 'uq_120_0');
            $table->index(['tenant_id', 'status'], 'ix_120_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_endpoints');
    }
};

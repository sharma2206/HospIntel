<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('ward_id');
            $table->foreign(['tenant_id', 'ward_id'], 'fk_53_ward_id')->references(['tenant_id', 'id'])->on('wards')->restrictOnDelete();
            $table->index(['tenant_id', 'ward_id'], 'ix_53_ward_id');
            $table->string('code', 191);
            $table->string('name', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'ward_id', 'code'], 'uq_53_0');
            $table->index(['tenant_id', 'status'], 'ix_53_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};

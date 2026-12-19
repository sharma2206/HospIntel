<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('floor_id');
            $table->foreign(['tenant_id', 'floor_id'], 'fk_2_floor_id')->references(['tenant_id', 'id'])->on('floors')->restrictOnDelete();
            $table->index(['tenant_id', 'floor_id'], 'ix_2_floor_id');
            $table->string('code', 191);
            $table->string('name', 191);
            $table->string('type', 191);
            $table->unique(['tenant_id', 'code'], 'uq_2_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};

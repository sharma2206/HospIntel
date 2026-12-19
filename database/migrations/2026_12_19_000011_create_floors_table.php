<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floors', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('building_id');
            $table->foreign(['tenant_id', 'building_id'], 'fk_1_building_id')->references(['tenant_id', 'id'])->on('buildings')->restrictOnDelete();
            $table->index(['tenant_id', 'building_id'], 'ix_1_building_id');
            $table->string('code', 191);
            $table->string('name', 191);
            $table->unique(['tenant_id', 'building_id', 'code'], 'uq_1_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floors');
    }
};

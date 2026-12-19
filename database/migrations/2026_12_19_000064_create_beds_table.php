<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('room_id');
            $table->foreign(['tenant_id', 'room_id'], 'fk_54_room_id')->references(['tenant_id', 'id'])->on('rooms')->restrictOnDelete();
            $table->index(['tenant_id', 'room_id'], 'ix_54_room_id');
            $table->string('code', 191);
            $table->string('status', 191);
            $table->unique(['tenant_id', 'room_id', 'code'], 'uq_54_0');
            $table->index(['tenant_id', 'status'], 'ix_54_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beds');
    }
};

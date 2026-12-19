<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specimen_status_histories', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('specimen_id');
            $table->foreign(['tenant_id', 'specimen_id'], 'fk_106_specimen_id')->references(['tenant_id', 'id'])->on('specimens')->restrictOnDelete();
            $table->index(['tenant_id', 'specimen_id'], 'ix_106_specimen_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_106_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_106_actor_id');
            $table->string('from_status', 191);
            $table->string('to_status', 191);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specimen_status_histories');
    }
};

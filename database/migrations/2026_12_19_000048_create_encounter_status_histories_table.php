<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encounter_status_histories', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('encounter_id');
            $table->foreign(['tenant_id', 'encounter_id'], 'fk_38_encounter_id')->references(['tenant_id', 'id'])->on('encounters')->restrictOnDelete();
            $table->index(['tenant_id', 'encounter_id'], 'ix_38_encounter_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_38_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_38_actor_id');
            $table->string('from_status', 191);
            $table->string('to_status', 191);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encounter_status_histories');
    }
};

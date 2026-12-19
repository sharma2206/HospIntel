<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('approval_request_id');
            $table->foreign(['tenant_id', 'approval_request_id'], 'fk_8_approval_request_id')->references(['tenant_id', 'id'])->on('approval_requests')->restrictOnDelete();
            $table->index(['tenant_id', 'approval_request_id'], 'ix_8_approval_request_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_8_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_8_actor_id');
            $table->string('from_status', 191);
            $table->string('to_status', 191);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_histories');
    }
};

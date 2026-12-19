<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_status_histories', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_58_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_58_admission_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_58_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_58_actor_id');
            $table->string('from_status', 191);
            $table->string('to_status', 191);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_status_histories');
    }
};

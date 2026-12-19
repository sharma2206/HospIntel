<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bed_transfers', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_57_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_57_admission_id');
            $table->foreignId('from_bed_id');
            $table->foreign(['tenant_id', 'from_bed_id'], 'fk_57_from_bed_id')->references(['tenant_id', 'id'])->on('beds')->restrictOnDelete();
            $table->index(['tenant_id', 'from_bed_id'], 'ix_57_from_bed_id');
            $table->foreignId('to_bed_id');
            $table->foreign(['tenant_id', 'to_bed_id'], 'fk_57_to_bed_id')->references(['tenant_id', 'id'])->on('beds')->restrictOnDelete();
            $table->index(['tenant_id', 'to_bed_id'], 'ix_57_to_bed_id');
            $table->foreignId('actor_id');
            $table->foreign(['tenant_id', 'actor_id'], 'fk_57_actor_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'actor_id'], 'ix_57_actor_id');
            $table->dateTime('transferred_at');
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bed_transfers');
    }
};

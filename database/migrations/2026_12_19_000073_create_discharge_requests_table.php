<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discharge_requests', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('admission_id');
            $table->foreign(['tenant_id', 'admission_id'], 'fk_63_admission_id')->references(['tenant_id', 'id'])->on('admissions')->restrictOnDelete();
            $table->index(['tenant_id', 'admission_id'], 'ix_63_admission_id');
            $table->foreignId('requested_by');
            $table->foreign(['tenant_id', 'requested_by'], 'fk_63_requested_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'requested_by'], 'ix_63_requested_by');
            $table->string('status', 191);
            $table->dateTime('requested_at');
            $table->index(['tenant_id', 'status'], 'ix_63_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discharge_requests');
    }
};

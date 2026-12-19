<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medication_indents', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_85_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_85_facility_id');
            $table->foreignId('store_id');
            $table->foreign(['tenant_id', 'store_id'], 'fk_85_store_id')->references(['tenant_id', 'id'])->on('stores')->restrictOnDelete();
            $table->index(['tenant_id', 'store_id'], 'ix_85_store_id');
            $table->foreignId('requested_by');
            $table->foreign(['tenant_id', 'requested_by'], 'fk_85_requested_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'requested_by'], 'ix_85_requested_by');
            $table->string('status', 191);
            $table->dateTime('requested_at');
            $table->index(['tenant_id', 'status'], 'ix_85_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_indents');
    }
};

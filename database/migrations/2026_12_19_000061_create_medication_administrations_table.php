<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medication_administrations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('prescription_item_id');
            $table->foreign(['tenant_id', 'prescription_item_id'], 'fk_51_prescription_item_id')->references(['tenant_id', 'id'])->on('prescription_items')->restrictOnDelete();
            $table->index(['tenant_id', 'prescription_item_id'], 'ix_51_prescription_item_id');
            $table->foreignId('administered_by');
            $table->foreign(['tenant_id', 'administered_by'], 'fk_51_administered_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'administered_by'], 'ix_51_administered_by');
            $table->string('dose', 191);
            $table->dateTime('administered_at');
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_51_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_administrations');
    }
};

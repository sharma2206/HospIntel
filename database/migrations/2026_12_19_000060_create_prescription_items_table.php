<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('prescription_id');
            $table->foreign(['tenant_id', 'prescription_id'], 'fk_50_prescription_id')->references(['tenant_id', 'id'])->on('prescriptions')->restrictOnDelete();
            $table->index(['tenant_id', 'prescription_id'], 'ix_50_prescription_id');
            $table->foreignId('medicine_id');
            $table->foreign(['tenant_id', 'medicine_id'], 'fk_50_medicine_id')->references(['tenant_id', 'id'])->on('medicines')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_id'], 'ix_50_medicine_id');
            $table->string('dose', 191);
            $table->string('route', 191);
            $table->string('frequency', 191);
            $table->unsignedBigInteger('duration_days');
            $table->decimal('quantity', 18, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};

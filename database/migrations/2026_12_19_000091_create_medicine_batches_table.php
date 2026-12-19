<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('medicine_id');
            $table->foreign(['tenant_id', 'medicine_id'], 'fk_81_medicine_id')->references(['tenant_id', 'id'])->on('medicines')->restrictOnDelete();
            $table->index(['tenant_id', 'medicine_id'], 'ix_81_medicine_id');
            $table->string('batch_number', 191);
            $table->date('expiry_date');
            $table->date('manufacture_date')->nullable();
            $table->unique(['tenant_id', 'medicine_id', 'batch_number'], 'uq_81_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
    }
};

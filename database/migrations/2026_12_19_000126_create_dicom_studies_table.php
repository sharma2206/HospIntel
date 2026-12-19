<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dicom_studies', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('radiology_order_id');
            $table->foreign(['tenant_id', 'radiology_order_id'], 'fk_116_radiology_order_id')->references(['tenant_id', 'id'])->on('radiology_orders')->restrictOnDelete();
            $table->index(['tenant_id', 'radiology_order_id'], 'ix_116_radiology_order_id');
            $table->string('study_instance_uid', 191);
            $table->string('storage_reference', 191);
            $table->unique(['tenant_id', 'study_instance_uid'], 'uq_116_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dicom_studies');
    }
};

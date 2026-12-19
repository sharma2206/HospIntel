<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('doctor_code', 50);
            $table->string('registration_number', 100)->nullable();
            $table->string('display_name', 160);
            $table->string('doctor_type', 40)->default('consultant');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['tenant_id', 'doctor_code'], 'doctors_tenant_code_unique');
            $table->unique(['tenant_id', 'registration_number'], 'doctors_tenant_registration_unique');
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};

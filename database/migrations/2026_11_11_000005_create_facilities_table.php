<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organizational_unit_id')->constrained()->cascadeOnDelete();
            $table->string('name', 160);
            $table->string('code', 40);
            $table->string('facility_type', 40)->default('hospital');
            $table->string('phone', 30)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('address_line_1', 200)->nullable();
            $table->string('address_line_2', 200)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->char('country_code', 2)->default('IN');
            $table->string('timezone', 64)->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['tenant_id', 'code'], 'facilities_tenant_code_unique');
            $table->index(['tenant_id', 'organizational_unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};

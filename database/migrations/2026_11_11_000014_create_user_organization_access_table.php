<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_organization_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tenant_user_id')->constrained('tenant_users')->cascadeOnDelete();
            $table->foreignId('organizational_unit_id')->constrained()->cascadeOnDelete();
            $table->string('access_level', 20)->default('read');
            $table->timestamps();
            $table->unique(['tenant_id', 'tenant_user_id', 'organizational_unit_id'], 'user_org_access_unique');
            $table->index(['tenant_id', 'organizational_unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_organization_access');
    }
};

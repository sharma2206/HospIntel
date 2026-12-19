<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizational_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->string('name', 160);
            $table->string('code', 40);
            $table->string('unit_type', 40)->default('hospital');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['tenant_id', 'organization_id', 'code'], 'org_units_tenant_org_code_unique');
            $table->index(['tenant_id', 'parent_id']);
            $table->index(['tenant_id', 'unit_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizational_units');
    }
};

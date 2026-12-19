<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name', 140);
            $table->string('slug', 100);
            $table->string('dashboard_type', 40)->default('executive');
            $table->string('visibility', 20)->default('role');
            $table->boolean('is_default')->default(false);
            $table->string('status', 20)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['tenant_id', 'slug'], 'dashboard_definitions_tenant_slug_unique');
            $table->index(['tenant_id', 'dashboard_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_definitions');
    }
};

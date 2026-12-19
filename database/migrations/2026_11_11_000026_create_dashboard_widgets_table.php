<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dashboard_definition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kpi_definition_id')->nullable()->constrained()->nullOnDelete();
            $table->string('widget_type', 40);
            $table->string('title', 140);
            $table->json('configuration')->nullable();
            $table->unsignedSmallInteger('position_x')->default(0);
            $table->unsignedSmallInteger('position_y')->default(0);
            $table->unsignedSmallInteger('width')->default(4);
            $table->unsignedSmallInteger('height')->default(3);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->index(['tenant_id', 'dashboard_definition_id']);
            $table->index(['tenant_id', 'kpi_definition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};

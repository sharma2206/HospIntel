<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('setting_group', 80)->default('general');
            $table->string('setting_key', 120);
            $table->longText('setting_value')->nullable();
            $table->string('value_type', 20)->default('string');
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();
            $table->unique(['tenant_id', 'setting_group', 'setting_key'], 'tenant_settings_unique');
            $table->index(['tenant_id', 'setting_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_settings');
    }
};

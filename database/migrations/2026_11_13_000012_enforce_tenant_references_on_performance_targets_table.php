<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'kpi_definition_id'], 'legacy_tenant_fk_11_0')->references(['tenant_id', 'id'])->on('kpi_definitions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_11_0');
        });
    }
};

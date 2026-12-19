<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'dashboard_definition_id'], 'legacy_tenant_fk_12_0')->references(['tenant_id', 'id'])->on('dashboard_definitions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'kpi_definition_id'], 'legacy_tenant_fk_12_1')->references(['tenant_id', 'id'])->on('kpi_definitions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_12_0');
            $table->dropForeign('legacy_tenant_fk_12_1');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'kpi_category_id'], 'legacy_tenant_fk_10_0')->references(['tenant_id', 'id'])->on('kpi_categories')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_10_0');
        });
    }
};

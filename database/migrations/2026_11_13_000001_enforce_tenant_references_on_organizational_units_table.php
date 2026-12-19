<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizational_units', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'organization_id'], 'legacy_tenant_fk_0_0')->references(['tenant_id', 'id'])->on('organizations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'parent_id'], 'legacy_tenant_fk_0_1')->references(['tenant_id', 'id'])->on('organizational_units')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('organizational_units', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_0_0');
            $table->dropForeign('legacy_tenant_fk_0_1');
        });
    }
};

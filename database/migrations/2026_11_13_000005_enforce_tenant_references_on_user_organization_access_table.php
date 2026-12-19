<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_organization_access', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'tenant_user_id'], 'legacy_tenant_fk_4_0')->references(['tenant_id', 'id'])->on('tenant_users')->restrictOnDelete();
            $table->foreign(['tenant_id', 'organizational_unit_id'], 'legacy_tenant_fk_4_1')->references(['tenant_id', 'id'])->on('organizational_units')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_organization_access', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_4_0');
            $table->dropForeign('legacy_tenant_fk_4_1');
        });
    }
};

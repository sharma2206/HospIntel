<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_department_access', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'tenant_user_id'], 'legacy_tenant_fk_5_0')->references(['tenant_id', 'id'])->on('tenant_users')->restrictOnDelete();
            $table->foreign(['tenant_id', 'department_id'], 'legacy_tenant_fk_5_1')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_department_access', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_5_0');
            $table->dropForeign('legacy_tenant_fk_5_1');
        });
    }
};

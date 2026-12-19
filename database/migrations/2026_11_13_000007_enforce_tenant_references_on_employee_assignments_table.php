<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_assignments', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'employee_id'], 'legacy_tenant_fk_6_0')->references(['tenant_id', 'id'])->on('employees')->restrictOnDelete();
            $table->foreign(['tenant_id', 'organizational_unit_id'], 'legacy_tenant_fk_6_1')->references(['tenant_id', 'id'])->on('organizational_units')->restrictOnDelete();
            $table->foreign(['tenant_id', 'facility_id'], 'legacy_tenant_fk_6_2')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->foreign(['tenant_id', 'department_id'], 'legacy_tenant_fk_6_3')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'designation_id'], 'legacy_tenant_fk_6_4')->references(['tenant_id', 'id'])->on('designations')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employee_assignments', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_6_0');
            $table->dropForeign('legacy_tenant_fk_6_1');
            $table->dropForeign('legacy_tenant_fk_6_2');
            $table->dropForeign('legacy_tenant_fk_6_3');
            $table->dropForeign('legacy_tenant_fk_6_4');
        });
    }
};

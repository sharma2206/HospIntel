<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_assignments', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'doctor_id'], 'legacy_tenant_fk_9_0')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->foreign(['tenant_id', 'facility_id'], 'legacy_tenant_fk_9_1')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->foreign(['tenant_id', 'department_id'], 'legacy_tenant_fk_9_2')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'specialty_id'], 'legacy_tenant_fk_9_3')->references(['tenant_id', 'id'])->on('specialties')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('doctor_assignments', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_9_0');
            $table->dropForeign('legacy_tenant_fk_9_1');
            $table->dropForeign('legacy_tenant_fk_9_2');
            $table->dropForeign('legacy_tenant_fk_9_3');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_specialties', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'doctor_id'], 'legacy_tenant_fk_8_0')->references(['tenant_id', 'id'])->on('doctors')->restrictOnDelete();
            $table->foreign(['tenant_id', 'specialty_id'], 'legacy_tenant_fk_8_1')->references(['tenant_id', 'id'])->on('specialties')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('doctor_specialties', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_8_0');
            $table->dropForeign('legacy_tenant_fk_8_1');
        });
    }
};

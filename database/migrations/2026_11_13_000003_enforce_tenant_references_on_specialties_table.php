<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('specialties', function (Blueprint $table) {
            $table->foreign(['tenant_id', 'department_id'], 'legacy_tenant_fk_2_0')->references(['tenant_id', 'id'])->on('departments')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('specialties', function (Blueprint $table) {
            $table->dropForeign('legacy_tenant_fk_2_0');
        });
    }
};

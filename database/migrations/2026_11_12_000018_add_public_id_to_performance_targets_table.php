<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->ulid('public_id')->nullable()->unique();
            $table->unique(['tenant_id', 'id']);

        });
        DB::table('performance_targets')->whereNull('public_id')->chunkById(500, function ($records) {
            foreach ($records as $record) {
                DB::table('performance_targets')->where('id', $record->id)->update(['public_id' => (string) Str::ulid()]);
            }
        });
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->ulid('public_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {

            $table->dropUnique(['tenant_id', 'id']);
            $table->dropUnique(['public_id']);
            $table->dropColumn('public_id');
        });
    }
};

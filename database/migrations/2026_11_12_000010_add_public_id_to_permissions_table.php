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
        Schema::table('permissions', function (Blueprint $table) {
            $table->ulid('public_id')->nullable()->unique();

        });
        DB::table('permissions')->whereNull('public_id')->chunkById(500, function ($records) {
            foreach ($records as $record) {
                DB::table('permissions')->where('id', $record->id)->update(['public_id' => (string) Str::ulid()]);
            }
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->ulid('public_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {

            $table->dropUnique(['public_id']);
            $table->dropColumn('public_id');
        });
    }
};

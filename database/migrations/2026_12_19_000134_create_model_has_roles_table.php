<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignId('role_id');
            $table->unsignedBigInteger('model_id');
            $table->string('model_type', 160);
            $table->foreign(['tenant_id', 'role_id'])->references(['tenant_id', 'id'])->on('roles')->restrictOnDelete();
            $table->foreign(['tenant_id', 'model_id'])->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->primary(['tenant_id', 'role_id', 'model_id', 'model_type']);
            $table->index(['model_id', 'model_type']);
        });

        DB::table('user_roles')
            ->join('tenant_users', 'tenant_users.id', '=', 'user_roles.tenant_user_id')
            ->select('user_roles.id', 'user_roles.tenant_id', 'user_roles.role_id', 'tenant_users.user_id')
            ->chunkById(500, function ($assignments) {
                DB::table('model_has_roles')->insert($assignments->map(fn ($assignment) => [
                    'tenant_id' => $assignment->tenant_id,
                    'role_id' => $assignment->role_id,
                    'model_id' => $assignment->user_id,
                    'model_type' => User::class,
                ])->all());
            }, 'user_roles.id', 'id');
    }

    public function down(): void
    {
        Schema::dropIfExists('model_has_roles');
    }
};

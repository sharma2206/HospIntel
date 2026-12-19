<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_transitions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('workflow_definition_id');
            $table->foreign(['tenant_id', 'workflow_definition_id'], 'fk_6_workflow_definition_id')->references(['tenant_id', 'id'])->on('workflow_definitions')->restrictOnDelete();
            $table->index(['tenant_id', 'workflow_definition_id'], 'ix_6_workflow_definition_id');
            $table->string('from_status', 191);
            $table->string('to_status', 191);
            $table->string('permission_code', 191);
            $table->unique(['tenant_id', 'workflow_definition_id', 'from_status', 'to_status'], 'uq_6_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_transitions');
    }
};

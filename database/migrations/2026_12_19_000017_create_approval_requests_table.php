<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('facility_id');
            $table->foreign(['tenant_id', 'facility_id'], 'fk_7_facility_id')->references(['tenant_id', 'id'])->on('facilities')->restrictOnDelete();
            $table->index(['tenant_id', 'facility_id'], 'ix_7_facility_id');
            $table->foreignId('workflow_definition_id');
            $table->foreign(['tenant_id', 'workflow_definition_id'], 'fk_7_workflow_definition_id')->references(['tenant_id', 'id'])->on('workflow_definitions')->restrictOnDelete();
            $table->index(['tenant_id', 'workflow_definition_id'], 'ix_7_workflow_definition_id');
            $table->foreignId('requested_by');
            $table->foreign(['tenant_id', 'requested_by'], 'fk_7_requested_by')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'requested_by'], 'ix_7_requested_by');
            $table->string('subject_type', 191);
            $table->string('subject_id', 191);
            $table->string('status', 191);
            $table->index(['tenant_id', 'status'], 'ix_7_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_requests');
    }
};

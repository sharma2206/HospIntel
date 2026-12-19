<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radiology_report_versions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->foreignId('radiology_report_id');
            $table->foreign(['tenant_id', 'radiology_report_id'], 'fk_115_radiology_report_id')->references(['tenant_id', 'id'])->on('radiology_reports')->restrictOnDelete();
            $table->index(['tenant_id', 'radiology_report_id'], 'ix_115_radiology_report_id');
            $table->foreignId('author_id');
            $table->foreign(['tenant_id', 'author_id'], 'fk_115_author_id')->references(['tenant_id', 'user_id'])->on('tenant_users')->restrictOnDelete();
            $table->index(['tenant_id', 'author_id'], 'ix_115_author_id');
            $table->unsignedBigInteger('version');
            $table->text('body');
            $table->dateTime('signed_at')->nullable();
            $table->unique(['tenant_id', 'radiology_report_id', 'version'], 'uq_115_0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radiology_report_versions');
    }
};

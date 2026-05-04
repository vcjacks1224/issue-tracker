<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('category', ['bug', 'feature', 'enhancement', 'documentation', 'infrastructure', 'other'])->default('other');
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed', 'escalated'])->default('open');
            $table->text('summary')->nullable();
            $table->text('next_action')->nullable();
            $table->boolean('is_escalated')->default(false);
            $table->text('escalation_reason')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
            $table->index('priority');
            $table->index('status');
            $table->index('is_escalated');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tickets store a snapshot of the originating template so later template
     * edits do not corrupt analytics, scoring history, or user context.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 20)->index();
            $table->string('difficulty', 20)->index();
            $table->string('aws_service', 100)->index();
            $table->string('title', 160);
            $table->text('description');
            $table->json('expected_solution');
            $table->json('tags')->nullable();
            $table->string('status', 20)->default('open')->index();
            $table->unsignedSmallInteger('attempts_count')->default(0);
            $table->unsignedSmallInteger('max_score')->default(100);
            $table->unsignedSmallInteger('score')->nullable();
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->timestamp('generated_at');
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'tickets_user_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

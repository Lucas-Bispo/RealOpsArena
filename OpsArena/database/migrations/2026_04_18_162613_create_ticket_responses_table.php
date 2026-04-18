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
     * Responses keep every attempt for future audit logging, coaching, and
     * score review instead of overwriting the latest submission.
     */
    public function up(): void
    {
        Schema::create('ticket_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('selected_option', 10)->nullable();
            $table->text('command_text')->nullable();
            $table->text('free_text_answer')->nullable();
            $table->json('evaluation_metadata')->nullable();
            $table->boolean('is_correct')->default(false)->index();
            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->text('feedback');
            $table->text('explanation');
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->index(['ticket_id', 'submitted_at'], 'ticket_responses_ticket_submitted_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_responses');
    }
};

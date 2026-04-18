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
     * Templates live separately from generated tickets so catalog changes do
     * not retroactively alter historical gameplay or score reviews.
     */
    public function up(): void
    {
        Schema::create('task_templates', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->index();
            $table->string('difficulty', 20)->index();
            $table->string('aws_service', 100)->index();
            $table->string('title', 160);
            $table->text('description');
            $table->json('expected_solution');
            $table->json('tags')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category', 'difficulty', 'is_active'], 'task_templates_selection_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_templates');
    }
};

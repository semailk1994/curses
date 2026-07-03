<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coding_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('title', 255);
            $table->text('description');
            $table->text('initial_code')->nullable();
            $table->text('solution_code')->nullable();
            $table->json('test_cases')->nullable();
            $table->string('language', 50);
            $table->string('difficulty', 20)->default('easy');
            $table->json('hints')->nullable();
            $table->timestamps();
        });

        Schema::create('exercise_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('coding_exercises')->cascadeOnDelete();
            $table->text('code');
            $table->string('status', 20)->default('pending');
            $table->integer('score')->nullable();
            $table->text('feedback')->nullable();
            $table->json('test_results')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_submissions');
        Schema::dropIfExists('coding_exercises');
    }
};

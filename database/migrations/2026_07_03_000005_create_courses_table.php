<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('description');
            $table->longText('full_description')->nullable();
            $table->string('level', 20)->default('beginner');
            $table->string('language', 5)->default('az');
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('subscription_required')->default(false);
            $table->integer('duration')->nullable()->comment('Duration in minutes');
            $table->integer('lessons_count')->default(0);
            $table->integer('students_count')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->json('requirements')->nullable();
            $table->json('what_you_will_learn')->nullable();
            $table->json('target_audience')->nullable();
            $table->string('featured_image')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // Pivot table for course-technologies
        Schema::create('course_technology', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
            $table->primary(['course_id', 'technology_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_technology');
        Schema::dropIfExists('courses');
    }
};

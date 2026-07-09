<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_courses', function (Blueprint $table) {
            $table->foreignId('last_lesson_id')
                ->nullable()
                ->after('progress')
                ->constrained('lessons')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_courses', function (Blueprint $table) {
            $table->dropForeign(['last_lesson_id']);
            $table->dropColumn('last_lesson_id');
        });
    }
};

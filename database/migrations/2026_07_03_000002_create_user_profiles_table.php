<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('occupation', 255)->nullable();
            $table->string('education', 255)->nullable();
            $table->string('programming_experience', 20)->nullable();
            $table->json('interests')->nullable();
            $table->json('social_links')->nullable();
            $table->json('notification_settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};

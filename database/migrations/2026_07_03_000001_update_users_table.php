<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('password');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('phone', 20)->nullable()->after('bio');
            $table->string('telegram_id')->nullable()->after('phone');
            $table->string('github_id')->nullable()->after('telegram_id');
            $table->string('google_id')->nullable()->after('github_id');
            $table->string('role', 20)->default('student')->after('google_id');
            $table->string('status', 20)->default('active')->after('role');
            $table->timestamp('last_login_at')->nullable()->after('status');
            $table->json('preferences')->nullable()->after('last_login_at');
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar', 'bio', 'phone', 'telegram_id', 'github_id', 'google_id',
                'role', 'status', 'last_login_at', 'preferences', 'deleted_at'
            ]);
        });
    }
};

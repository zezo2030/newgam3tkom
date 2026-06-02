<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 180)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');                          // bcrypt hash — never serialized

            // Extended fields (data-model.md §5)
            $table->string('avatar', 255)->nullable();
            $table->unsignedBigInteger('total_points')->default(0)->index(); // leaderboard order
            $table->enum('role', ['player', 'admin'])->default('player');
            $table->boolean('is_enabled')->default(true);        // disabled → sign-in refused (FR-026)
            $table->unsignedInteger('current_streak')->default(0);
            $table->date('last_activity_date')->nullable();      // drives daily streak logic (Q2)

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};

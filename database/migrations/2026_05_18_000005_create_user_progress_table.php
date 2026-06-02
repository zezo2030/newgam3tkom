<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id', 'user_progress_user_id_foreign')->cascadeOnDelete();
            $table->foreignId('game_id')->constrained('games', 'id', 'user_progress_game_id_foreign')->cascadeOnDelete();
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('points_awarded')->default(0);
            $table->boolean('is_first_completion')->default(false);
            $table->unsignedInteger('streak_count')->default(0);
            $table->timestamp('completed_at');
            $table->timestamps();

            // Guard against double-awarding on simultaneous submits (data-model.md §6)
            $table->unique(['user_id', 'game_id', 'completed_at'], 'user_game_completed_at_unique');
            $table->index(['user_id', 'game_id']);
            $table->index('completed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};

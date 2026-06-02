<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories', 'id', 'games_category_id_foreign')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('icon', 16)->nullable();
            $table->unsignedInteger('points')->default(0);
            $table->enum('type', ['quiz', 'timed', 'pvp', 'tournament'])->default('quiz');
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};

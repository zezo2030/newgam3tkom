<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('path_id')->constrained('paths', 'id', 'categories_path_id_foreign')->cascadeOnDelete();
            $table->string('icon', 16)->nullable();
            $table->string('name', 150);
            $table->string('color_from', 9)->nullable();
            $table->string('color_to', 9)->nullable();
            $table->string('badge', 60)->nullable();
            $table->string('players_label', 60)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
